<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var string $formType
 * @var string $actionUrl
 * @var bool $isAvailable
 * @var ?array $submissionResult
 * @var string $csrfToken
 * @var string $submissionToken
 * @var array $site
 * @var array $old
 * @var array $errors
 * @var string $unavailableMessage
 * @var string $submitLabel
 * @var ?string $messageLabel
 * @var ?string $messageHint
 */
$e = static fn (?string $v): string => View::e($v);
$errors = $errors ?? [];
$old = $old ?? [
    'full_name' => '',
    'email' => '',
    'company' => '',
    'service' => '',
    'industry' => '',
    'project_ref' => '',
    'message' => '',
];
$submitLabel = $submitLabel ?? 'Send inquiry';
$messageLabel = $messageLabel ?? 'Brief description';
$messageHint = $messageHint ?? 'Share what you are trying to improve. Do not paste confidential spreadsheets, customer records, or attachments here.';
?>

<?php if ($submissionResult !== null && ($submissionResult['status'] ?? '') === 'success'): ?>
  <div class="alert alert--success" role="status" aria-live="polite">
    <h2>Thanks. We’ve received your inquiry.</h2>
    <p>
      Reference: <strong><?= $e($submissionResult['reference_code'] ?? '') ?></strong>.
      <?php if (!empty($submissionResult['duplicate'])): ?>
        This matches your already-saved submission, so no duplicate record was created.
      <?php elseif (($submissionResult['notification_status'] ?? '') === 'failed'): ?>
        Your inquiry has been saved securely in our system for owner review; automated email alert delivery is queued for manual follow-up.
      <?php else: ?>
        Our team has been notified and will follow up using the contact details you provided.
      <?php endif; ?>
    </p>
  </div>
<?php elseif (!$isAvailable): ?>
  <div class="alert alert--unavailable" role="status">
    <h2>Online form intake is currently unavailable</h2>
    <p><?= $e($unavailableMessage) ?></p>
  </div>
<?php endif; ?>

<?php if ($submissionResult !== null && in_array($submissionResult['status'] ?? '', ['validation_error', 'rate_limited', 'error', 'unavailable'], true)): ?>
  <div class="alert <?= ($submissionResult['status'] === 'unavailable') ? 'alert--unavailable' : 'alert--error' ?>" role="alert">
    <h3><?= $submissionResult['status'] === 'unavailable' ? 'Form unavailable' : 'Please check your submission' ?></h3>
    <?php if (!empty($errors['_form'])): ?>
      <p><?= $e($errors['_form']) ?></p>
    <?php elseif (!empty($submissionResult['message'])): ?>
      <p><?= $e($submissionResult['message']) ?></p>
    <?php else: ?>
      <p>Review the highlighted fields below and submit again.</p>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php if ($isAvailable && ($submissionResult['status'] ?? '') !== 'success'): ?>
  <form method="post" action="<?= $e($actionUrl) ?>" class="form-card" novalidate data-inquiry-form>
    <input type="hidden" name="inquiry_type" value="<?= $e($formType) ?>">
    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
    <input type="hidden" name="submission_token" value="<?= $e($submissionToken) ?>">

    <div class="hp-field" aria-hidden="true">
      <label for="contact-url-check-<?= $e($formType) ?>">Leave this field blank</label>
      <input type="text" id="contact-url-check-<?= $e($formType) ?>" name="contact_url_check" tabindex="-1" autocomplete="off" value="">
    </div>

    <div class="form-grid">
      <div class="form-grid form-grid--2">
        <div class="field">
          <label for="field-name-<?= $e($formType) ?>">Your name <span aria-hidden="true">*</span></label>
          <input
            type="text"
            id="field-name-<?= $e($formType) ?>"
            name="full_name"
            required
            maxlength="120"
            autocomplete="name"
            value="<?= $e($old['full_name'] ?? '') ?>"
            <?= isset($errors['full_name']) ? 'aria-invalid="true" aria-describedby="err-name-' . $e($formType) . '"' : '' ?>
          >
          <?php if (isset($errors['full_name'])): ?>
            <span class="field__error" id="err-name-<?= $e($formType) ?>"><?= $e($errors['full_name']) ?></span>
          <?php endif; ?>
        </div>

        <div class="field">
          <label for="field-email-<?= $e($formType) ?>">Email address <span aria-hidden="true">*</span></label>
          <input
            type="email"
            id="field-email-<?= $e($formType) ?>"
            name="email"
            required
            maxlength="190"
            autocomplete="email"
            value="<?= $e($old['email'] ?? '') ?>"
            <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="err-email-' . $e($formType) . '"' : '' ?>
          >
          <?php if (isset($errors['email'])): ?>
            <span class="field__error" id="err-email-<?= $e($formType) ?>"><?= $e($errors['email']) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($formType === 'project' || $formType === 'partnership'): ?>
        <div class="field">
          <label for="field-company-<?= $e($formType) ?>">
            Company or organization<?= $formType === 'project' ? ' <span aria-hidden="true">*</span>' : ' (optional)' ?>
          </label>
          <input
            type="text"
            id="field-company-<?= $e($formType) ?>"
            name="company"
            <?= $formType === 'project' ? 'required' : '' ?>
            maxlength="160"
            autocomplete="organization"
            value="<?= $e($old['company'] ?? '') ?>"
            <?= isset($errors['company']) ? 'aria-invalid="true" aria-describedby="err-company-' . $e($formType) . '"' : '' ?>
          >
          <?php if (isset($errors['company'])): ?>
            <span class="field__error" id="err-company-<?= $e($formType) ?>"><?= $e($errors['company']) ?></span>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($formType === 'project'): ?>
        <div class="form-grid form-grid--2">
          <div class="field">
            <label for="field-service-project">Service focus (optional)</label>
            <select id="field-service-project" name="service">
              <option value="">Select a service (optional)</option>
              <?php foreach ($site['services_options'] as $slug => $label): ?>
                <option value="<?= $e($slug) ?>" <?= ($old['service'] ?? '') === $slug ? 'selected' : '' ?>>
                  <?= $e($label) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field">
            <label for="field-industry-project">Industry (optional)</label>
            <select id="field-industry-project" name="industry">
              <option value="">Select an industry (optional)</option>
              <?php foreach ($site['industries_options'] as $slug => $label): ?>
                <option value="<?= $e($slug) ?>" <?= ($old['industry'] ?? '') === $slug ? 'selected' : '' ?>>
                  <?= $e($label) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($formType === 'support'): ?>
        <div class="field">
          <label for="field-project-ref">Project or engagement reference <span aria-hidden="true">*</span></label>
          <input
            type="text"
            id="field-project-ref"
            name="project_ref"
            required
            maxlength="80"
            value="<?= $e($old['project_ref'] ?? '') ?>"
            placeholder="e.g., Retail Pilot Q4 or Statement of Work ID"
            <?= isset($errors['project_ref']) ? 'aria-invalid="true" aria-describedby="err-project-ref"' : '' ?>
          >
          <?php if (isset($errors['project_ref'])): ?>
            <span class="field__error" id="err-project-ref"><?= $e($errors['project_ref']) ?></span>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="field">
        <label for="field-message-<?= $e($formType) ?>"><?= $e($messageLabel) ?> <span aria-hidden="true">*</span></label>
        <textarea
          id="field-message-<?= $e($formType) ?>"
          name="message"
          required
          maxlength="3000"
          aria-describedby="hint-message-<?= $e($formType) ?><?= isset($errors['message']) ? ' err-message-' . $e($formType) : '' ?>"
          <?= isset($errors['message']) ? 'aria-invalid="true"' : '' ?>
        ><?= $e($old['message'] ?? '') ?></textarea>
        <span class="field__hint" id="hint-message-<?= $e($formType) ?>"><?= $e($messageHint) ?></span>
        <?php if (isset($errors['message'])): ?>
          <span class="field__error" id="err-message-<?= $e($formType) ?>"><?= $e($errors['message']) ?></span>
        <?php endif; ?>
      </div>

      <div>
        <button type="submit" class="btn btn--primary"><?= $e($submitLabel) ?></button>
      </div>
    </div>
  </form>
<?php endif; ?>
