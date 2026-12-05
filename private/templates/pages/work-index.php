<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $work
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$index = $work['index'];
$examples = $work['examples'];
$caseStudies = array_filter($work['case_studies'] ?? [], static fn (array $cs): bool => ($cs['approval_status'] ?? '') === 'approved');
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
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Launch Examples</span>
      <h2>Worked retail and consumer goods scenarios</h2>
      <p>Every figure below is clearly labeled sample data demonstrating how Darsenne frames inputs, calculations, human review, and pilot measurement.</p>
    </div>

    <div class="grid grid--2">
      <?php foreach ($examples as $ex): ?>
        <article class="card">
          <figure class="figure-card" style="margin-bottom: 0.4rem;">
            <?= $view->picture($ex['image']['slug'], $ex['image']['alt'], '', '(max-width: 719px) 100vw, 540px') ?>
          </figure>
          <div class="card__meta">
            <span class="badge badge--sample"><?= $e($ex['badge']) ?></span>
            <span class="badge badge--neutral"><?= $e($ex['industry']) ?></span>
            <span class="badge badge--neutral"><?= $e($ex['service']) ?></span>
          </div>
          <h3><?= $e($ex['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($ex['summary']) ?></p>
          <div class="card__footer">
            <a class="card__link" href="/work/<?= $e($ex['slug']) ?>">
              Inspect worked example <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($caseStudies !== []): ?>
      <div class="section-header" style="margin-top: 3.5rem;">
        <span class="eyebrow">Approved Client Case Studies</span>
        <h2>Verified engagement outcomes</h2>
      </div>
      <div class="grid grid--2">
        <?php foreach ($caseStudies as $cs): ?>
          <article class="card">
            <span class="badge badge--open" style="align-self: flex-start;">Approved case study</span>
            <h3><?= $e($cs['title']) ?></h3>
            <p><strong>Baseline:</strong> <?= $e($cs['baseline']) ?></p>
            <p><strong>Measurement period:</strong> <?= $e($cs['measurement_period']) ?></p>
            <p><strong>Outcome:</strong> <?= $e($cs['outcome']) ?></p>
            <p style="color: var(--text-muted); font-size: 0.88rem;"><strong>Limitations:</strong> <?= $e($cs['limitations']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => 'Want to test this workflow on your own data?',
    'supporting' => 'Share a brief description of your store or distributor setup to explore a scoped diagnostic.',
    'primary' => ['label' => 'Discuss a project', 'href' => '/contact'],
    'secondary' => ['label' => 'How We Work', 'href' => '/how-we-work'],
]) ?>
