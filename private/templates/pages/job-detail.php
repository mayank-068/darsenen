<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $company
 * @var array $careers
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$role = $careers['roles']['business-operations-intern'];
$contact = $careers['hiring_contact'];
$jobCopy = $company['careers']['job_copy'];
$isOpen = !empty($role['is_open']);
$mailtoHref = 'mailto:' . $contact['email'] . '?subject=' . rawurlencode($role['mailto_subject']);
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <div class="cta-row" style="margin-bottom: 0.9rem;">
        <?php if ($isOpen): ?>
          <span class="badge badge--open">Open for applications</span>
        <?php else: ?>
          <span class="badge badge--closed">Applications closed</span>
        <?php endif; ?>
        <span class="badge badge--pine"><?= $e($role['location']) ?></span>
        <span class="badge badge--pine"><?= $e($role['employment_type']) ?></span>
      </div>
      <h1><?= $e($role['title']) ?></h1>
      <p class="lead"><?= $e($role['summary']) ?></p>

      <?php if ($isOpen): ?>
        <div class="cta-row" style="margin-top: 1.5rem;">
          <a class="btn btn--primary" href="<?= $e($mailtoHref) ?>">Apply by email</a>
          <a class="btn btn--secondary-dark" href="#how-to-apply">Application instructions</a>
        </div>
        <p style="margin-top: 0.75rem; font-size: 0.88rem; color: var(--text-on-dark-muted);">
          Clicking <strong>Apply by email</strong> opens a draft to <strong><?= $e($contact['email']) ?></strong>. Attach your résumé and send the email to deliver your application.
        </p>
      <?php else: ?>
        <div class="cta-row" style="margin-top: 1.5rem;">
          <a class="btn btn--secondary-dark" href="/careers">Back to Careers</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <?php if (!$isOpen): ?>
      <div class="alert alert--error" role="status" style="margin-bottom: 1.5rem;">
        <h2>Applications closed</h2>
        <p><?= $e($role['closed_note']) ?> <a href="/careers" style="color: inherit; font-weight: 600;">Return to Careers</a>.</p>
      </div>
    <?php endif; ?>

    <dl class="spec-grid" aria-label="Role summary">
      <div class="spec-item">
        <dt>Location</dt>
        <dd><?= $e($role['location']) ?></dd>
      </div>
      <div class="spec-item">
        <dt>Duration</dt>
        <dd><?= $e($role['duration']) ?></dd>
      </div>
      <div class="spec-item">
        <dt>Schedule</dt>
        <dd><?= $e($role['schedule']) ?></dd>
      </div>
      <div class="spec-item">
        <dt>Stipend</dt>
        <dd><?= $e($role['stipend']) ?></dd>
      </div>
      <div class="spec-item">
        <dt>Hiring Contact</dt>
        <dd style="display: grid; gap: 0.25rem; justify-items: start;">
          <span><?= $e($contact['name']) ?></span>
          <span class="code-chip" style="font-size:0.82rem; padding: 0.15rem 0.45rem; font-weight: 500;"><?= $e($contact['email']) ?></span>
        </dd>
      </div>
      <?php if (!empty($role['geography'])): ?>
        <div class="spec-item">
          <dt>Geography</dt>
          <dd><?= $e($role['geography']) ?></dd>
        </div>
      <?php endif; ?>
      <?php if (!empty($role['timezone'])): ?>
        <div class="spec-item">
          <dt>Time Zone</dt>
          <dd><?= $e($role['timezone']) ?></dd>
        </div>
      <?php endif; ?>
      <?php if (!empty($role['application_deadline'])): ?>
        <div class="spec-item">
          <dt>Application Window</dt>
          <dd><?= $e($role['application_deadline']) ?></dd>
        </div>
      <?php endif; ?>
    </dl>
  </div>
</section>

<section class="section" style="padding-top: 1.5rem;">
  <div class="container">
    <article class="article-container prose">
      <section aria-labelledby="about-the-role">
        <h2 id="about-the-role">About the Role</h2>
        <?php foreach ($jobCopy['about_role'] as $p): ?>
          <p><?= $e($p) ?></p>
        <?php endforeach; ?>
      </section>

      <section aria-labelledby="what-youll-do">
        <h2 id="what-youll-do">What You’ll Do</h2>
        <ul class="check-list">
          <?php foreach ($jobCopy['what_you_will_do'] as $item): ?>
            <li><?= $e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section aria-labelledby="typical-assignment">
        <h2 id="typical-assignment">A Typical Assignment</h2>
        <div class="callout">
          <h3 style="margin-bottom: 0.5rem;"><?= $e($jobCopy['typical_assignment']['title']) ?></h3>
          <p><?= $e($jobCopy['typical_assignment']['intro']) ?></p>
          <ol class="check-list" style="margin-top: 0.65rem;">
            <?php foreach ($jobCopy['typical_assignment']['steps'] as $step): ?>
              <li><?= $e($step) ?></li>
            <?php endforeach; ?>
          </ol>
        </div>
      </section>

      <section aria-labelledby="what-youll-bring">
        <h2 id="what-youll-bring">What You’ll Bring</h2>
        <ul class="check-list">
          <?php foreach ($jobCopy['what_you_will_bring'] as $item): ?>
            <li><?= $e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section aria-labelledby="what-youll-learn">
        <h2 id="what-youll-learn">What You’ll Learn</h2>
        <ul class="check-list">
          <?php foreach ($jobCopy['what_you_will_learn'] as $item): ?>
            <li><?= $e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section aria-labelledby="how-to-apply" id="how-to-apply">
        <h2>How to Apply</h2>
        <?php if ($isOpen): ?>
          <div class="card card--warm" style="margin-top: 0.75rem;">
            <p><?= $e($jobCopy['how_to_apply']['workflow']) ?></p>
            <p><?= $e($jobCopy['how_to_apply']['button_note']) ?></p>

            <div style="display: grid; gap: 0.6rem; padding: 0.9rem; background: #ffffff; border: 1px solid var(--surface-ink-muted); border-radius: var(--radius-sm);">
              <div>
                <strong style="font-size: 0.85rem;">Email address (selectable for webmail):</strong><br>
                <span class="code-chip"><?= $e($contact['email']) ?></span>
              </div>
              <div>
                <strong style="font-size: 0.85rem;">Exact subject line:</strong><br>
                <span class="code-chip"><?= $e($role['mailto_subject']) ?></span>
              </div>
            </div>

            <div>
              <strong>Selection steps:</strong>
              <ol class="check-list" style="margin-top: 0.45rem;">
                <?php foreach ($jobCopy['how_to_apply']['process'] as $step): ?>
                  <li><?= $e($step) ?></li>
                <?php endforeach; ?>
              </ol>
              <p style="margin-top: 0.75rem; font-size: 0.92rem; color: var(--text-secondary);">
                <?= $e($jobCopy['how_to_apply']['ownership']) ?>
              </p>
            </div>

            <div class="cta-row" style="margin-top: 0.5rem;">
              <a class="btn btn--primary" href="<?= $e($mailtoHref) ?>">Apply by email</a>
              <a class="btn btn--secondary-light" href="/contact?tab=recruiting">Questions about this role?</a>
            </div>
          </div>
        <?php else: ?>
          <div class="alert alert--error" role="status" style="margin-top: 0.75rem;">
            <h3>Applications closed</h3>
            <p><?= $e($role['closed_note']) ?></p>
            <p style="margin-top: 0.6rem;"><a href="/careers" style="color: inherit; font-weight: 600;">Back to Careers</a></p>
          </div>
        <?php endif; ?>
      </section>
    </article>
  </div>
</section>
