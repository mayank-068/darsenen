<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $company
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$hww = $company['how_we_work'];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($hww['eyebrow']) ?></span>
      <h1><?= $e($hww['headline']) ?></h1>
      <p class="lead"><?= $e($hww['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid--2">
    <?php foreach ($hww['stages'] as $st): ?>
      <article class="card">
        <div class="card__meta">
          <span class="step-num">STAGE <?= $e($st['step']) ?></span>
          <span>&middot;</span>
          <span><?= $e($st['duration']) ?></span>
          <span>&middot;</span>
          <span class="badge badge--neutral"><?= $e($st['commercial']) ?></span>
        </div>
        <h2><?= $e($st['title']) ?></h2>
        <p style="color: var(--text-secondary);"><?= $e($st['summary']) ?></p>

        <div>
          <strong style="font-size: 0.88rem; color: var(--pine-900);">Deliverables:</strong>
          <ul class="check-list" style="margin-top: 0.45rem;">
            <?php foreach ($st['deliverables'] as $del): ?>
              <li><?= $e($del) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="callout" style="margin-top: auto; padding: 0.85rem 1rem; font-size: 0.9rem;">
          <strong>Client decision point:</strong> <?= $e($st['decision_point']) ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <div class="container" style="margin-top: 2rem;">
    <div class="callout callout--pine">
      <strong>Commercial approach:</strong> <?= $e($hww['pricing_note']) ?>
    </div>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => 'Start with an introductory conversation',
    'supporting' => 'Share your reporting or replenishment priorities and we will outline whether a 2–3 week diagnostic fits.',
    'primary' => ['label' => 'Discuss a project', 'href' => '/contact'],
    'secondary' => ['label' => 'Review Data Handling', 'href' => '/data-handling'],
]) ?>
