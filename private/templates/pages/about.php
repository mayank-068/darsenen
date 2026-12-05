<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $company
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$about = $company['about'];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($about['eyebrow']) ?></span>
      <h1><?= $e($about['headline']) ?></h1>
      <p class="lead"><?= $e($about['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split-feature">
    <figure class="figure-card">
      <?= $view->picture($about['image']['slug'], $about['image']['alt'], '', '(max-width: 899px) 100vw, 560px', true) ?>
      <figcaption><?= $e($about['image']['caption']) ?></figcaption>
    </figure>

    <div style="display: grid; gap: 1rem;">
      <span class="eyebrow">How Teams Collaborate</span>
      <h2>Consultants, data engineers, and your planners in one loop</h2>
      <?php foreach ($about['collaboration'] as $col): ?>
        <div class="card card--warm" style="padding: 1.1rem 1.2rem;">
          <h3><?= $e($col['role']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($col['focus']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--warm">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Working Principles</span>
      <h2>What shapes our consulting work</h2>
    </div>

    <div class="grid grid--2">
      <?php foreach ($about['principles'] as $pr): ?>
        <article class="card">
          <h3><?= $e($pr['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($pr['body']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="cta-row" style="margin-top: 2rem;">
      <a class="btn btn--secondary-light" href="/how-we-work">See How We Work</a>
      <a class="btn btn--secondary-light" href="/data-handling">Review Data Handling</a>
      <a class="card__link" href="/careers">Explore Careers <span aria-hidden="true">&rarr;</span></a>
    </div>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => 'Want to discuss a practical retail or consumer data problem?',
    'supporting' => 'Tell us what decision or weekly report needs fixing.',
    'primary' => ['label' => 'Discuss a project', 'href' => '/contact'],
    'secondary' => ['label' => 'See Worked Examples', 'href' => '/work'],
]) ?>
