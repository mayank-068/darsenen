<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $example
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
$table = $example['sample_table'];
$evalRows = $example['evaluation']['metrics'];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <div class="cta-row" style="margin-bottom: 0.9rem;">
        <span class="badge badge--sample"><?= $e($example['badge']) ?> &middot; Sample data</span>
        <span class="badge badge--pine"><?= $e($example['industry']) ?></span>
        <span class="badge badge--pine"><?= $e($example['service']) ?></span>
      </div>
      <h1><?= $e($example['title']) ?></h1>
      <p class="lead"><?= $e($example['summary']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid--2" style="align-items: start;">
    <article class="card">
      <span class="eyebrow">1. Problem</span>
      <h2>Why the aggregate view misleads</h2>
      <p style="color: var(--text-secondary);"><?= $e($example['problem']) ?></p>
    </article>

    <article class="card">
      <span class="eyebrow">2. Inputs</span>
      <h2>Source files and business rules used</h2>
      <ul class="check-list">
        <?php foreach ($example['inputs'] as $input): ?>
          <li><?= $e($input) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
  </div>
</section>

<section class="section section--warm">
  <div class="container">
    <div class="section-header">
      <span class="badge badge--sample" style="margin-bottom: 0.75rem;">Illustrative example &middot; Sample data</span>
      <h2>3. Sample output for review</h2>
      <p>All counts, velocities, and feed statuses below are sample data illustrating the decision format.</p>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <caption><?= $e($table['caption']) ?></caption>
        <thead>
          <tr>
            <?php foreach ($table['headers'] as $h): ?>
              <th scope="col"><?= $e($h) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($table['rows'] as $row): ?>
            <tr>
              <?php foreach ($row as $cell): ?>
                <td><?= $e($cell) ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ($example['slug'] === 'footwear-replenishment'): ?>
      <div class="chart-card" style="margin-top: 1.5rem;" role="figure" aria-labelledby="footwear-chart-label">
        <div class="chart-card__header">
          <strong id="footwear-chart-label">Illustrative Store A vs. Store B cover impact (5-pair transfer)</strong>
          <span class="badge badge--sample">Illustrative example &middot; Sample data</span>
        </div>
        <div class="chart-bars">
          <div class="chart-bar-row">
            <div class="chart-bar-row__label">
              <span>Store A before transfer (2 pairs &divide; 7/wk)</span>
              <span>0.3 wks</span>
            </div>
            <div class="chart-bar-track"><div class="chart-bar-fill chart-bar-fill--warn" style="width: 6%;"></div></div>
          </div>
          <div class="chart-bar-row">
            <div class="chart-bar-row__label">
              <span>Store A after proposed +5 transfer (7 pairs &divide; 7/wk)</span>
              <span>1.0 wk</span>
            </div>
            <div class="chart-bar-track"><div class="chart-bar-fill chart-bar-fill--lime" style="width: 20%;"></div></div>
          </div>
          <div class="chart-bar-row">
            <div class="chart-bar-row__label">
              <span>Store B before transfer (20 pairs &divide; 4/wk)</span>
              <span>5.0 wks</span>
            </div>
            <div class="chart-bar-track"><div class="chart-bar-fill" style="width: 100%;"></div></div>
          </div>
          <div class="chart-bar-row">
            <div class="chart-bar-row__label">
              <span>Store B after proposed -5 transfer (15 pairs &divide; 4/wk)</span>
              <span>3.75 wks</span>
            </div>
            <div class="chart-bar-track"><div class="chart-bar-fill chart-bar-fill--lime" style="width: 75%;"></div></div>
          </div>
        </div>
        <p class="chart-card__takeaway">
          Takeaway: Store A extends availability through the supplier lead-time window while Store B keeps 15 pairs (3.75 weeks of reserve cover).
        </p>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container grid grid--2" style="align-items: start;">
    <article class="card">
      <span class="eyebrow">4. Human Decision</span>
      <h2><?= $e($example['human_decision']['title']) ?></h2>
      <ul class="check-list">
        <?php foreach ($example['human_decision']['points'] as $pt): ?>
          <li><?= $e($pt) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>

    <article class="card">
      <span class="eyebrow">5. Evaluation</span>
      <h2><?= $e($example['evaluation']['title']) ?></h2>
      <div class="table-wrap" style="margin-top: 0.4rem;">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col"><?= $e($evalRows[0][0]) ?></th>
              <th scope="col"><?= $e($evalRows[0][1]) ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_slice($evalRows, 1) as $er): ?>
              <tr>
                <td><strong><?= $e($er[0]) ?></strong></td>
                <td><?= $e($er[1]) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="callout callout--warn" style="margin-top: 0.75rem;">
        <strong>Operational trade-offs:</strong> <?= $e($example['evaluation']['tradeoffs']) ?>
      </div>
    </article>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => 'Interested in applying this approach?',
    'supporting' => 'Discuss a scoped diagnostic or pilot with ' . $example['industry'] . ' and ' . $example['service'] . ' preselected.',
    'primary' => ['label' => $example['cta']['label'], 'href' => $example['cta']['href']],
    'secondary' => ['label' => 'Back to Worked Examples', 'href' => '/work'],
]) ?>
