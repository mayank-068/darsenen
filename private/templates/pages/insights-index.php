<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $insights
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$index = $insights['index'];
$articles = $insights['articles'];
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
  <div class="container grid grid--3">
    <?php foreach ($articles as $art): ?>
      <article class="card">
        <div class="card__meta">
          <span><?= $e($art['category']) ?></span>
          <span>&middot;</span>
          <span><?= $e($art['reading_time']) ?></span>
        </div>
        <h2><a href="/insights/<?= $e($art['slug']) ?>" style="color: inherit; text-decoration: none;"><?= $e($art['title']) ?></a></h2>
        <p style="color: var(--text-secondary);"><?= $e($art['summary']) ?></p>
        <div class="callout" style="padding: 0.85rem 1rem; font-size: 0.9rem;">
          <strong>Key takeaway:</strong> <?= $e($art['takeaway']) ?>
        </div>
        <div class="card__footer">
          <a class="card__link" href="/insights/<?= $e($art['slug']) ?>">
            Read full guide <span aria-hidden="true">&rarr;</span>
          </a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => 'Applying these checklists to your own reporting?',
    'supporting' => 'Share where your current exports fall short or explore our worked examples without registering.',
    'primary' => ['label' => 'Discuss a project', 'href' => '/contact'],
    'secondary' => ['label' => 'See Worked Examples', 'href' => '/work'],
]) ?>
