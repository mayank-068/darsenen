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
$careersCopy = $company['careers'];
$role = $careers['roles']['business-operations-intern'];
$contact = $careers['hiring_contact'];
$isOpen = !empty($role['is_open']);
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($careersCopy['eyebrow']) ?></span>
      <h1><?= $e($careersCopy['headline']) ?></h1>
      <p class="lead"><?= $e($careersCopy['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="opportunities-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Current Opportunities</span>
      <h2 id="opportunities-heading">Openings at Darsenne</h2>
    </div>

    <article class="card">
      <div class="card__meta">
        <?php if ($isOpen): ?>
          <span class="badge badge--open">Open for applications</span>
        <?php else: ?>
          <span class="badge badge--closed">Applications closed</span>
        <?php endif; ?>
        <span class="badge badge--neutral"><?= $e($role['location']) ?></span>
        <span class="badge badge--neutral"><?= $e($role['duration']) ?></span>
        <span class="badge badge--neutral"><?= $e($role['stipend']) ?></span>
      </div>

      <h3><a href="/careers/<?= $e($role['slug']) ?>" style="color: var(--pine-900); text-decoration: none;"><?= $e($role['title']) ?></a></h3>
      <p style="color: var(--text-secondary);"><?= $e($role['summary']) ?></p>
      <p style="font-size: 0.92rem; color: var(--text-muted);">
        Schedule: <?= $e($role['schedule']) ?>
        <?php if (!empty($role['geography'])): ?>
          &middot; Eligibility: <?= $e($role['geography']) ?>
        <?php endif; ?>
      </p>

      <div class="card__footer cta-row">
        <a class="btn <?= $isOpen ? 'btn--primary' : 'btn--secondary-light' ?>" href="/careers/<?= $e($role['slug']) ?>">
          <?= $isOpen ? 'View role and apply' : 'View role details (closed)' ?>
        </a>
        <a class="card__link" href="/contact?tab=recruiting">Ask a recruiting question <span aria-hidden="true">&rarr;</span></a>
      </div>
    </article>
  </div>
</section>

<section class="section section--warm" aria-labelledby="why-darsenne-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">What To Expect</span>
      <h2 id="why-darsenne-heading">Structured mentoring around real retail data</h2>
    </div>

    <div class="grid grid--3">
      <?php foreach ($careersCopy['why_darsenne'] as $item): ?>
        <article class="card">
          <h3><?= $e($item['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($item['body']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <p style="margin-top: 1.5rem; font-size: 0.94rem; color: var(--text-secondary);">
      Recruiting contact: <strong><?= $e($contact['name']) ?></strong> (<?= $e($contact['team']) ?>) &mdash;
      <span class="code-chip"><?= $e($contact['email']) ?></span>
    </p>
  </div>
</section>
