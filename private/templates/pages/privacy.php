<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $legal
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$privacy = $legal['privacy'];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($privacy['eyebrow']) ?></span>
      <h1><?= $e($privacy['headline']) ?></h1>
      <p class="lead"><?= $e($privacy['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <article class="article-container prose">
      <?php foreach ($privacy['sections'] as $sec): ?>
        <section>
          <h2><?= $e($sec['heading']) ?></h2>
          <?php foreach ($sec['paragraphs'] as $p): ?>
            <p><?= $e($p) ?></p>
          <?php endforeach; ?>
        </section>
      <?php endforeach; ?>

      <div class="card card--warm" style="margin-top: 1rem;">
        <h3>Submit a privacy request</h3>
        <p style="color: var(--text-secondary);">
          To request access, correction, or deletion of inquiry data you submitted through this site, use the Privacy Request tab on our Contact page.
        </p>
        <div class="cta-row">
          <a class="btn btn--primary btn--sm" href="/contact?tab=privacy">Open Privacy Request route</a>
          <a class="card__link" href="/data-handling">Client engagement Data Handling <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </article>
  </div>
</section>
