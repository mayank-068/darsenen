<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $industries
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$index = $industries['index'];
$items = $industries['items'];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($index['eyebrow']) ?></span>
      <h1><?= $e($index['headline']) ?></h1>
      <p class="lead"><?= $e($index['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid--2">
    <?php foreach ($items as $ind): ?>
      <article class="card">
        <figure class="figure-card" style="margin-bottom: 0.5rem;">
          <?= $view->picture($ind['image']['slug'], $ind['image']['alt'], '', '(max-width: 719px) 100vw, 520px') ?>
        </figure>
        <span class="badge badge--neutral" style="align-self: flex-start;"><?= $e($ind['title']) ?></span>
        <h2><?= $e($ind['headline']) ?></h2>
        <p style="color: var(--text-secondary);"><?= $e($ind['supporting']) ?></p>
        <strong style="font-size: 0.88rem; color: var(--pine-900);">Decisions this supports:</strong>
        <ul class="check-list">
          <?php foreach ($ind['decisions'] as $dec): ?>
            <li><?= $e($dec) ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="card__footer cta-row">
          <a class="btn btn--primary" href="/industries/<?= $e($ind['slug']) ?>">Explore <?= $e($ind['title']) ?></a>
          <a class="btn btn--secondary-light" href="<?= $e($ind['cta']['href']) ?>">Discuss a project</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
