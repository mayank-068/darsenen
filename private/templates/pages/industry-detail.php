<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $industry
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($industry['title']) ?></span>
      <h1><?= $e($industry['headline']) ?></h1>
      <p class="lead"><?= $e($industry['supporting']) ?></p>
      <div class="cta-row" style="margin-top: 1.5rem;">
        <a class="btn btn--primary" href="<?= $e($industry['cta']['href']) ?>"><?= $e($industry['cta']['label']) ?></a>
        <a class="btn btn--secondary-dark" href="<?= $e($industry['example_link']['href']) ?>">See worked example</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split-feature">
    <figure class="figure-card">
      <?= $view->picture($industry['image']['slug'], $industry['image']['alt'], '', '(max-width: 899px) 100vw, 560px', true) ?>
      <figcaption><?= $e($industry['image']['caption']) ?></figcaption>
    </figure>

    <div style="display: grid; gap: 1rem;">
      <span class="eyebrow">Weekly Decisions</span>
      <h2>Questions your planning and reporting workflow should answer</h2>
      <ul class="check-list">
        <?php foreach ($industry['decisions'] as $decision): ?>
          <li><?= $e($decision) ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="callout">
        <strong>Worked example:</strong>
        <a href="<?= $e($industry['example_link']['href']) ?>"><?= $e($industry['example_link']['label']) ?></a>
        <p style="margin-top: 0.35rem; color: var(--text-secondary);"><?= $e($industry['example_link']['note']) ?></p>
      </div>
    </div>
  </div>
</section>

<section class="section section--warm">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Operational Priorities</span>
      <h2>Core problems we address in <?= $e($industry['title']) ?></h2>
    </div>

    <div class="grid grid--2">
      <?php foreach ($industry['challenges'] as $ch): ?>
        <article class="card">
          <h3><?= $e($ch['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($ch['body']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => 'Planning a ' . $industry['title'] . ' data or reporting improvement?',
    'supporting' => 'Send us a short overview of your store or channel setup. Industry context will be prefilled for you.',
    'primary' => ['label' => $industry['cta']['label'], 'href' => $industry['cta']['href']],
    'secondary' => ['label' => 'Compare Industries', 'href' => '/industries'],
]) ?>
