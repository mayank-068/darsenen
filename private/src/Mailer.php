<?php
declare(strict_types=1);

namespace Darsenne;

use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    private array $smtp;

    public function __construct(array $smtpConfig)
    {
        $this->smtp = $smtpConfig;
    }

    /**
     * @return array{ok: bool, error: ?string}
     */
    public function sendNotification(
        string $toEmail,
        string $subject,
        string $bodyText,
        string $replyToEmail,
        string $replyToName
    ): array {
        $transport = (string) ($this->smtp['transport'] ?? 'smtp');
        $safeReplyEmail = $this->sanitizeHeaderValue($replyToEmail);
        $safeReplyName = $this->sanitizeHeaderValue($replyToName);
        $safeSubject = $this->sanitizeHeaderValue($subject);

        if ($transport === 'failing_mock') {
            return [
                'ok' => false,
                'error' => 'Simulated SMTP transport failure for verification.',
            ];
        }

        if ($transport === 'file') {
            return $this->writeToFileSink($toEmail, $safeSubject, $bodyText, $safeReplyEmail, $safeReplyName);
        }

        $host = (string) ($this->smtp['host'] ?? '');
        $username = (string) ($this->smtp['username'] ?? '');
        $password = (string) ($this->smtp['password'] ?? '');
        $fromEmail = (string) ($this->smtp['from_email'] ?? $username);
        $fromName = (string) ($this->smtp['from_name'] ?? 'Darsenne Website');
        $port = (int) ($this->smtp['port'] ?? 465);
        $encryption = strtolower((string) ($this->smtp['encryption'] ?? 'ssl'));
        $timeout = (int) ($this->smtp['timeout'] ?? 15);

        if ($host === '' || $username === '' || $password === '' || str_starts_with($password, 'CHANGE_ME_')) {
            return [
                'ok' => false,
                'error' => 'SMTP credentials are not configured.',
            ];
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = $host;
            $mail->SMTPAuth = true;
            $mail->Username = $username;
            $mail->Password = $password;
            $mail->Port = $port;
            $mail->Timeout = $timeout;
            $mail->CharSet = PHPMailer::CHARSET_UTF8;

            if ($encryption === 'tls' || $encryption === 'starttls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            }

            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($toEmail);
            if ($safeReplyEmail !== '' && filter_var($safeReplyEmail, FILTER_VALIDATE_EMAIL)) {
                $mail->addReplyTo($safeReplyEmail, $safeReplyName);
            }

            $mail->isHTML(false);
            $mail->Subject = $safeSubject;
            $mail->Body = $bodyText;

            $mail->send();
            return ['ok' => true, 'error' => null];
        } catch (PHPMailerException $e) {
            $shortMsg = substr(trim(preg_replace('/\s+/', ' ', $e->getMessage()) ?? 'SMTP error'), 0, 480);
            error_log('[Darsenne Mailer] Delivery failed: ' . $shortMsg);
            return ['ok' => false, 'error' => $shortMsg !== '' ? $shortMsg : 'SMTP delivery failed.'];
        } catch (\Throwable $e) {
            error_log('[Darsenne Mailer] Unexpected error.');
            return ['ok' => false, 'error' => 'Unexpected mail transport error.'];
        }
    }

    private function writeToFileSink(
        string $toEmail,
        string $subject,
        string $bodyText,
        string $replyToEmail,
        string $replyToName
    ): array {
        $dir = (string) ($this->smtp['file_sink_dir'] ?? '');
        if ($dir === '') {
            return ['ok' => false, 'error' => 'File mail sink directory not configured.'];
        }
        if (!is_dir($dir) && !@mkdir($dir, 0750, true)) {
            return ['ok' => false, 'error' => 'Unable to create file mail sink directory.'];
        }

        $filename = sprintf('%s_%s.json', gmdate('Ymd_His'), bin2hex(random_bytes(4)));
        $payload = json_encode([
            'timestamp_utc' => gmdate('c'),
            'from' => (string) ($this->smtp['from_email'] ?? 'noreply@darsenne.co.in'),
            'to' => $toEmail,
            'reply_to' => trim($replyToName . ' <' . $replyToEmail . '>'),
            'subject' => $subject,
            'body' => $bodyText,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($payload === false || @file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $payload) === false) {
            return ['ok' => false, 'error' => 'Failed writing to file mail sink.'];
        }

        return ['ok' => true, 'error' => null];
    }

    private function sanitizeHeaderValue(string $value): string
    {
        return trim(str_replace(["\r", "\n", "\0"], '', $value));
    }
}
