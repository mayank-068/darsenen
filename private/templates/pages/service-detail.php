<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $service
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$rows = $service['example_rows'] ?? [];
$headers = $rows[0] ?? [];
$bodyRows = array_slice($rows, 1);
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($service['title']) ?></span>
      <h1><?= $e($service['headline']) ?></h1>
      <p class="lead"><?= $e($service['summary']) ?></p>
      <div class="cta-row" style="margin-top: 1.5rem;">
        <a class="btn btn--primary" href="/contact?service=<?= $e($service['slug']) ?>">
          <?= $e($service['cta_label']) ?>
        </a>
        <a class="btn btn--secondary-dark" href="/how-we-work">See engagement stages</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid--2">
    <article class="card">
      <span class="eyebrow">Business Problem</span>
      <h2>Why teams ask for help here</h2>
      <p style="color: var(--text-secondary);"><?= $e($service['problem']) ?></p>
    </article>

    <article class="card">
      <span class="eyebrow">Typical Inputs</span>
      <h2>What we work from</h2>
      <ul class="check-list">
        <?php foreach ($service['inputs'] as $input): ?>
          <li><?= $e($input) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
  </div>
</section>

<section class="section section--warm">
  <div class="container grid grid--2">
    <article class="card">
      <span class="eyebrow">Deliverables</span>
      <h2>What your team receives</h2>
      <ul class="check-list">
        <?php foreach ($service['deliverables'] as $del): ?>
          <li><?= $e($del) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>

    <article class="card">
      <span class="eyebrow">Measurement</span>
      <h2>How success is measured</h2>
      <ul class="check-list">
        <?php foreach ($service['success_measures'] as $measure): ?>
          <li><?= $e($measure) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
  </div>
</section>

<?php if ($headers !== [] && $bodyRows !== []): ?>
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="badge badge--sample" style="margin-bottom: 0.75rem;">Illustrative example &middot; Sample data</span>
      <h2><?= $e($service['example_title']) ?></h2>
      <p><?= $e($service['example_note']) ?></p>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <caption><?= $e($service['example_title']) ?> (Illustrative sample data)</caption>
        <thead>
          <tr>
            <?php foreach ($headers as $h): ?>
              <th scope="col"><?= $e($h) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bodyRows as $row): ?>
            <tr>
              <?php foreach ($row as $cell): ?>
                <td><?= $e($cell) ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="callout" style="margin-top: 1.5rem;">
      <strong>Related walkthrough:</strong>
      <a href="<?= $e($service['related_example']['href']) ?>"><?= $e($service['related_example']['label']) ?></a>
      — <?= $e($service['related_example']['summary']) ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?= $view->partial('cta-band', [
    'headline' => 'Ready to scope ' . $service['title'] . '?',
    'supporting' => 'Start with a brief project note. Your inquiry form will open with ' . $service['title'] . ' preselected.',
    'primary' => ['label' => $service['cta_label'], 'href' => '/contact?service=' . $service['slug']],
    'secondary' => ['label' => 'All Services', 'href' => '/services'],
]) ?>
