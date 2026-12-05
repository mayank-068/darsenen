<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $company
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$dh = $company['data_handling'];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($dh['eyebrow']) ?></span>
      <h1><?= $e($dh['headline']) ?></h1>
      <p class="lead"><?= $e($dh['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid--2">
    <?php foreach ($dh['topics'] as $topic): ?>
      <article class="card">
        <h2><?= $e($topic['title']) ?></h2>
        <p style="color: var(--text-secondary);"><?= $e($topic['summary']) ?></p>
        <div class="callout" style="margin-top: auto; padding: 0.85rem 1rem; font-size: 0.9rem;">
          <?= $e($topic['scoping_note']) ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <div class="container" style="margin-top: 2rem;">
    <div class="card card--warm">
      <h3>Website privacy vs. client engagement data</h3>
      <p style="color: var(--text-secondary);">
        This page covers how client project data is scoped and handled during consulting engagements.
        For how this public website handles inquiry forms and recruiting emails, read our <a href="/privacy">Privacy Notice</a>.
      </p>
    </div>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => 'Need a technical or procurement walkthrough?',
    'supporting' => 'Send us your IT or procurement questions—we will follow up directly without requesting sensitive files on the web form.',
    'primary' => ['label' => 'Request follow-up', 'href' => '/contact'],
    'secondary' => ['label' => 'How We Work', 'href' => '/how-we-work'],
]) ?>
