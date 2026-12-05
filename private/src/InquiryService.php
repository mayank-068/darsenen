<?php
declare(strict_types=1);

namespace Darsenne;

use PDO;
use PDOException;

final class InquiryService
{
    private Database $db;
    private Mailer $mailer;
    private array $routing;
    private array $siteConfig;

    public function __construct(Database $db, Mailer $mailer, array $routing, array $siteConfig)
    {
        $this->db = $db;
        $this->mailer = $mailer;
        $this->routing = $routing;
        $this->siteConfig = $siteConfig;
    }

    public function isRouteConfigured(string $type): bool
    {
        if (!isset($this->routing[$type])) {
            return false;
        }
        $to = trim((string) ($this->routing[$type]['to'] ?? ''));
        return $to !== '' && filter_var($to, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function isIntakeAvailable(string $type): bool
    {
        return $this->isRouteConfigured($type) && $this->db->isAvailable();
    }

    public function ensureCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function issueSubmissionToken(string $type): string
    {
        if (!isset($_SESSION['submission_tokens']) || !is_array($_SESSION['submission_tokens'])) {
            $_SESSION['submission_tokens'] = [];
        }
        $token = bin2hex(random_bytes(16));
        $_SESSION['submission_tokens'][$type] = $token;
        return $token;
    }

    /**
     * Handle POST submission for any inquiry type.
     *
     * @return array{
     *   status: 'success'|'validation_error'|'unavailable'|'rate_limited'|'error',
     *   reference_code?: string,
     *   duplicate?: bool,
     *   notification_status?: string,
     *   errors?: array<string, string>,
     *   old?: array<string, string>,
     *   message?: string
     * }
     */
    public function submit(string $type, array $post, string $sourcePage = '/contact'): array
    {
        $allowedTypes = array_keys($this->siteConfig['inquiry_types']);
        if (!in_array($type, $allowedTypes, true)) {
            return [
                'status' => 'error',
                'message' => 'Unknown inquiry type.',
            ];
        }

        if (!$this->isIntakeAvailable($type)) {
            return [
                'status' => 'unavailable',
                'message' => 'Online form intake for this route is currently unavailable.',
            ];
        }

        // CSRF validation
        $csrfSubmitted = (string) ($post['csrf_token'] ?? '');
        $csrfExpected = (string) ($_SESSION['csrf_token'] ?? '');
        if ($csrfSubmitted === '' || $csrfExpected === '' || !hash_equals($csrfExpected, $csrfSubmitted)) {
            return [
                'status' => 'validation_error',
                'errors' => ['_form' => 'Your session expired before submitting. Please review your details and submit again.'],
                'old' => $this->extractOld($post),
            ];
        }

        // Honeypot trap (legitimate users leave this empty)
        $honeypot = trim((string) ($post['contact_url_check'] ?? ''));
        if ($honeypot !== '') {
            return [
                'status' => 'validation_error',
                'errors' => ['_form' => 'Submission could not be accepted. Please try again.'],
                'old' => $this->extractOld($post),
            ];
        }

        // Rate limiting per session (without logging PII)
        $now = time();
        $recent = $_SESSION['inquiry_timestamps'] ?? [];
        $recent = array_values(array_filter($recent, static fn (int $ts): bool => ($now - $ts) < 600));
        if (count($recent) >= 5) {
            return [
                'status' => 'rate_limited',
                'errors' => ['_form' => 'You have sent several inquiries in a short period. Please wait a few minutes before submitting another.'],
                'old' => $this->extractOld($post),
            ];
        }

        // Normalize & validate fields
        $old = $this->extractOld($post);
        $errors = $this->validate($type, $old);
        if ($errors !== []) {
            return [
                'status' => 'validation_error',
                'errors' => $errors,
                'old' => $old,
            ];
        }

        // Idempotency key prevents duplicate records on reload or double-click
        $submissionToken = trim((string) ($post['submission_token'] ?? ''));
        if ($submissionToken === '') {
            $submissionToken = bin2hex(random_bytes(8));
        }
        $sessionSalt = session_id() !== '' ? session_id() : 'nosess';
        $idempotencyKey = hash('sha256', implode('|', [
            $sessionSalt,
            $type,
            $submissionToken,
            strtolower($old['email']),
            $old['message'],
        ]));

        $pdo = $this->db->getPdo();
        if ($pdo === null) {
            return [
                'status' => 'unavailable',
                'message' => 'Inquiry storage is temporarily unavailable.',
            ];
        }

        // Check if this exact submission already succeeded (reload / double-submit)
        $existingStmt = $pdo->prepare('SELECT reference_code, notification_status FROM inquiries WHERE idempotency_key = :key LIMIT 1');
        $existingStmt->execute([':key' => $idempotencyKey]);
        $existing = $existingStmt->fetch();
        if ($existing !== false) {
            return [
                'status' => 'success',
                'reference_code' => (string) $existing['reference_code'],
                'notification_status' => (string) $existing['notification_status'],
                'duplicate' => true,
            ];
        }

        $recipient = trim((string) $this->routing[$type]['to']);
        $referenceCode = 'DAR-' . gmdate('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        try {
            $insert = $pdo->prepare(
                'INSERT INTO inquiries (
                    reference_code, inquiry_type, idempotency_key,
                    service_slug, industry_slug, project_ref,
                    full_name, email, company, message, source_page,
                    submission_status, notification_status, notification_recipient
                ) VALUES (
                    :reference_code, :inquiry_type, :idempotency_key,
                    :service_slug, :industry_slug, :project_ref,
                    :full_name, :email, :company, :message, :source_page,
                    :submission_status, :notification_status, :notification_recipient
                )'
            );

            $insert->execute([
                ':reference_code' => $referenceCode,
                ':inquiry_type' => $type,
                ':idempotency_key' => $idempotencyKey,
                ':service_slug' => $type === 'project' && $old['service'] !== '' ? $old['service'] : null,
                ':industry_slug' => $type === 'project' && $old['industry'] !== '' ? $old['industry'] : null,
                ':project_ref' => $type === 'support' && $old['project_ref'] !== '' ? $old['project_ref'] : null,
                ':full_name' => $old['full_name'],
                ':email' => $old['email'],
                ':company' => $old['company'] !== '' ? $old['company'] : null,
                ':message' => $old['message'],
                ':source_page' => substr($sourcePage, 0, 190),
                ':submission_status' => 'accepted',
                ':notification_status' => 'pending',
                ':notification_recipient' => $recipient,
            ]);
        } catch (PDOException $e) {
            // Handle rare race condition on unique idempotency_key
            if ((string) $e->getCode() === '23000') {
                $existingStmt->execute([':key' => $idempotencyKey]);
                $raceRow = $existingStmt->fetch();
                if ($raceRow !== false) {
                    return [
                        'status' => 'success',
                        'reference_code' => (string) $raceRow['reference_code'],
                        'notification_status' => (string) $raceRow['notification_status'],
                        'duplicate' => true,
                    ];
                }
            }
            error_log('[Darsenne Inquiry] Failed to insert inquiry: ' . $e->getCode());
            return [
                'status' => 'unavailable',
                'message' => 'We could not save your inquiry right now. Please try again shortly.',
            ];
        }

        // Record rate-limit timestamp after durable save
        $recent[] = $now;
        $_SESSION['inquiry_timestamps'] = $recent;

        // Attempt notification separately; never discard the durable inquiry if email fails
        $subjectPrefix = (string) ($this->routing[$type]['subject_prefix'] ?? '[Darsenne Inquiry]');
        $subject = sprintf('%s %s (%s)', $subjectPrefix, $old['full_name'], $referenceCode);
        $bodyText = $this->formatNotificationBody($type, $referenceCode, $old, $sourcePage);

        $mailResult = $this->mailer->sendNotification(
            $recipient,
            $subject,
            $bodyText,
            $old['email'],
            $old['full_name']
        );

        $notifStatus = $mailResult['ok'] ? 'sent' : 'failed';
        $notifError = $mailResult['ok'] ? null : $mailResult['error'];
        $notifiedAt = $mailResult['ok'] ? gmdate('Y-m-d H:i:s') : null;

        try {
            $update = $pdo->prepare(
                'UPDATE inquiries
                 SET notification_status = :status,
                     notification_error = :error,
                     notification_attempts = notification_attempts + 1,
                     notified_at = :notified_at
                 WHERE reference_code = :ref'
            );
            $update->execute([
                ':status' => $notifStatus,
                ':error' => $notifError,
                ':notified_at' => $notifiedAt,
                ':ref' => $referenceCode,
            ]);
        } catch (PDOException $e) {
            error_log('[Darsenne Inquiry] Failed updating notification status: ' . $e->getCode());
        }

        return [
            'status' => 'success',
            'reference_code' => $referenceCode,
            'notification_status' => $notifStatus,
            'duplicate' => false,
        ];
    }

    private function extractOld(array $post): array
    {
        $service = trim((string) ($post['service'] ?? ''));
        $industry = trim((string) ($post['industry'] ?? ''));

        if (!array_key_exists($service, $this->siteConfig['services_options'])) {
            $service = '';
        }
        if (!array_key_exists($industry, $this->siteConfig['industries_options'])) {
            $industry = '';
        }

        return [
            'full_name' => $this->normalizeSingleLine((string) ($post['full_name'] ?? '')),
            'email' => $this->normalizeSingleLine((string) ($post['email'] ?? '')),
            'company' => $this->normalizeSingleLine((string) ($post['company'] ?? '')),
            'service' => $service,
            'industry' => $industry,
            'project_ref' => $this->normalizeSingleLine((string) ($post['project_ref'] ?? '')),
            'message' => trim(str_replace("\0", '', (string) ($post['message'] ?? ''))),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function validate(string $type, array $data): array
    {
        $errors = [];

        if ($data['full_name'] === '' || mb_strlen($data['full_name']) < 2) {
            $errors['full_name'] = 'Enter your full name.';
        } elseif (mb_strlen($data['full_name']) > 120) {
            $errors['full_name'] = 'Name must be 120 characters or fewer.';
        }

        if ($data['email'] === '' || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Enter a valid work or personal email address.';
        } elseif (mb_strlen($data['email']) > 190) {
            $errors['email'] = 'Email address must be 190 characters or fewer.';
        }

        if ($type === 'project') {
            if ($data['company'] === '' || mb_strlen($data['company']) < 2) {
                $errors['company'] = 'Enter your company or organization name.';
            } elseif (mb_strlen($data['company']) > 160) {
                $errors['company'] = 'Company name must be 160 characters or fewer.';
            }
        } elseif ($data['company'] !== '' && mb_strlen($data['company']) > 160) {
            $errors['company'] = 'Organization name must be 160 characters or fewer.';
        }

        if ($type === 'support') {
            if ($data['project_ref'] === '' || mb_strlen($data['project_ref']) < 2) {
                $errors['project_ref'] = 'Enter your project or engagement reference.';
            } elseif (mb_strlen($data['project_ref']) > 80) {
                $errors['project_ref'] = 'Project reference must be 80 characters or fewer.';
            }
        }

        if ($data['message'] === '' || mb_strlen($data['message']) < 10) {
            $errors['message'] = 'Provide a brief summary (at least 10 characters).';
        } elseif (mb_strlen($data['message']) > 3000) {
            $errors['message'] = 'Summary must be 3,000 characters or fewer.';
        }

        return $errors;
    }

    private function formatNotificationBody(string $type, string $referenceCode, array $data, string $sourcePage): string
    {
        $lines = [
            'Darsenne Website Inquiry',
            '========================',
            'Reference: ' . $referenceCode,
            'Inquiry Type: ' . ($this->siteConfig['inquiry_types'][$type] ?? $type),
            'Submitted At (UTC): ' . gmdate('Y-m-d H:i:s'),
            'Source Path: ' . $sourcePage,
            '',
            'Name: ' . $data['full_name'],
            'Email: ' . $data['email'],
        ];

        if ($data['company'] !== '') {
            $lines[] = 'Company: ' . $data['company'];
        }
        if ($type === 'project' && $data['service'] !== '') {
            $lines[] = 'Service Focus: ' . ($this->siteConfig['services_options'][$data['service']] ?? $data['service']);
        }
        if ($type === 'project' && $data['industry'] !== '') {
            $lines[] = 'Industry: ' . ($this->siteConfig['industries_options'][$data['industry']] ?? $data['industry']);
        }
        if ($type === 'support' && $data['project_ref'] !== '') {
            $lines[] = 'Project Reference: ' . $data['project_ref'];
        }

        $lines[] = '';
        $lines[] = 'Message:';
        $lines[] = $data['message'];

        return implode("\n", $lines) . "\n";
    }

    private function normalizeSingleLine(string $value): string
    {
        return trim((string) preg_replace('/[\r\n\0]+/', ' ', $value));
    }
}
