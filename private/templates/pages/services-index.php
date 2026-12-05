<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $services
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$index = $services['index'];
$items = $services['items'];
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

<section class="section" aria-labelledby="sequence-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Typical Sequence</span>
      <h2 id="sequence-heading">How clean source data becomes a weekly decision</h2>
      <p>Clients often start with Data Engineering or Reporting &amp; BI before turning on store-level replenishment proposals.</p>
    </div>

    <div class="grid grid--4">
      <?php foreach ($index['sequence'] as $seq): ?>
        <article class="card">
          <span class="step-num">STEP <?= $e($seq['step']) ?></span>
          <h3><?= $e($seq['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($seq['detail']) ?></p>
          <div class="card__footer">
            <a class="card__link" href="/services/<?= $e($seq['service_slug']) ?>">
              Explore capability <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--warm" aria-labelledby="capabilities-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Service Details</span>
      <h2 id="capabilities-heading">What your team receives in each practice area</h2>
    </div>

    <div class="grid grid--2">
      <?php foreach ($items as $svc): ?>
        <article class="card">
          <h3><?= $e($svc['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($svc['summary']) ?></p>
          <div>
            <strong style="font-size: 0.86rem; color: var(--pine-900);">Key deliverables:</strong>
            <ul class="check-list" style="margin-top: 0.45rem;">
              <?php foreach (array_slice($svc['deliverables'], 0, 3) as $del): ?>
                <li><?= $e($del) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="card__footer cta-row">
            <a class="card__link" href="/services/<?= $e($svc['slug']) ?>">
              Read <?= $e($svc['title']) ?> details <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => 'Not sure which capability fits first?',
    'supporting' => 'A 2–3 week Diagnostic inspects your actual exports and maps the quickest path to reliable reporting or replenishment.',
    'primary' => ['label' => 'Discuss a project', 'href' => '/contact?service=not-sure'],
    'secondary' => ['label' => 'Review How We Work', 'href' => '/how-we-work'],
]) ?>
