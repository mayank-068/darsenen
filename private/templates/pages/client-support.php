<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $legal
 * @var array $site
 * @var array $breadcrumbs
 * @var bool $isAvailable
 * @var ?array $submissionResult
 * @var string $csrfToken
 * @var string $submissionToken
 * @var array $old
 * @var array $errors
 */
$e = static fn (?string $v): string => View::e($v);
$copy = $legal['client_support'];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($copy['eyebrow']) ?></span>
      <h1><?= $e($copy['headline']) ?></h1>
      <p class="lead"><?= $e($copy['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid--2" style="align-items: start;">
    <div style="display: grid; gap: 1.25rem;">
      <article class="card">
        <span class="eyebrow">Step 1 &mdash; Primary Route</span>
        <h2>Use your agreed project channel first</h2>
        <ul class="check-list">
          <?php foreach ($copy['primary_channel_steps'] as $step): ?>
            <li><?= $e($step) ?></li>
          <?php endforeach; ?>
        </ul>
      </article>

      <div class="callout callout--warn">
        <strong>Confidentiality reminder:</strong> <?= $e($copy['confidential_notice']) ?>
      </div>

      <div class="card card--warm">
        <h3>Looking to start a new engagement instead?</h3>
        <p style="color: var(--text-secondary); font-size: 0.94rem;">
          New project inquiries and diagnostic requests are handled separately from active client support.
        </p>
        <div>
          <a class="card__link" href="/contact">Go to Project Inquiries <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </div>

    <div>
      <h2 style="margin-bottom: 0.75rem;">Fallback support notice</h2>
      <p style="color: var(--text-secondary); margin-bottom: 1.15rem;">
        If you cannot reach your primary project channel, use this fallback form when active. Follow-up follows your engagement’s agreed support process.
      </p>

      <?= $view->partial('inquiry-form', [
          'formType' => 'support',
          'actionUrl' => '/client-support',
          'isAvailable' => $isAvailable,
          'submissionResult' => $submissionResult,
          'csrfToken' => $csrfToken,
          'submissionToken' => $submissionToken,
          'site' => $site,
          'old' => $old,
          'errors' => $errors,
          'unavailableMessage' => 'The fallback web support form is not configured in this environment. Please contact your engagement lead through your agreed project channel.',
          'submitLabel' => 'Submit support notice',
          'messageLabel' => 'Brief issue summary',
          'messageHint' => 'Describe the affected report, feed, or week without pasting raw client files or credentials.',
      ]) ?>
    </div>
  </div>
</section>
