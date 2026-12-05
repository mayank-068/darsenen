<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $home
 * @var array $articles
 */
$e = static fn (?string $v): string => View::e($v);
?>

<section class="hero dark-band" aria-labelledby="hero-heading">
  <div class="container hero__grid">
    <div class="hero__copy">
      <span class="eyebrow"><?= $e($home['hero']['eyebrow']) ?></span>
      <h1 id="hero-heading"><?= $e($home['hero']['headline']) ?></h1>
      <p class="lead"><?= $e($home['hero']['supporting']) ?></p>
      <div class="cta-row">
        <a class="btn btn--primary" href="<?= $e($home['hero']['primary_cta']['href']) ?>">
          <?= $e($home['hero']['primary_cta']['label']) ?>
        </a>
        <a class="btn btn--secondary-dark" href="<?= $e($home['hero']['secondary_cta']['href']) ?>">
          <?= $e($home['hero']['secondary_cta']['label']) ?>
        </a>
      </div>
    </div>

    <div class="hero__visual">
      <div class="hero__image-frame">
        <?= $view->picture(
            $home['hero']['image']['slug'],
            $home['hero']['image']['alt'],
            '',
            '(max-width: 959px) 100vw, 560px',
            true
        ) ?>
      </div>
      <?= $view->partial('sample-recommendation', ['showLink' => true]) ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="problems-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Problems We Solve</span>
      <h2 id="problems-heading">Where retail and consumer data breaks down</h2>
      <p>Disconnected spreadsheets and aggregate averages hide the operational gaps that cost margin every week.</p>
    </div>

    <div class="grid grid--3">
      <?php foreach ($home['problems'] as $problem): ?>
        <article class="card">
          <h3><?= $e($problem['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($problem['summary']) ?></p>
          <div class="card__footer">
            <a class="card__link" href="<?= $e($problem['href']) ?>">
              <?= $e($problem['link_label']) ?> <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--warm" aria-labelledby="what-we-do-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">What We Do</span>
      <h2 id="what-we-do-heading">Practical capabilities from source feeds to planner action</h2>
      <p>Every engagement focuses on concrete operational outputs your team can review, reconcile, and own.</p>
    </div>

    <div class="grid grid--4">
      <?php foreach ($home['services_overview'] as $svc): ?>
        <article class="card">
          <h3><?= $e($svc['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($svc['receives']) ?></p>
          <div class="card__footer">
            <a class="card__link" href="<?= $e($svc['href']) ?>">
              View <?= $e($svc['title']) ?> <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="industries-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Who We Work With</span>
      <h2 id="industries-heading">Tailored to multi-store retailers and consumer brands</h2>
      <p>We structure data pipelines and weekly outputs around the specific decisions each commercial team makes.</p>
    </div>

    <div class="grid grid--2">
      <?php foreach ($home['industries'] as $ind): ?>
        <article class="card">
          <span class="badge badge--neutral" style="align-self: flex-start;"><?= $e($ind['title']) ?></span>
          <h3><?= $e($ind['headline']) ?></h3>
          <ul class="check-list">
            <?php foreach ($ind['decisions'] as $decision): ?>
              <li><?= $e($decision) ?></li>
            <?php endforeach; ?>
          </ul>
          <div class="card__footer">
            <a class="card__link" href="<?= $e($ind['href']) ?>">
              <?= $e($ind['cta_label']) ?> <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--white" aria-labelledby="worked-example-heading">
  <div class="container split-feature">
    <div>
      <span class="badge badge--sample" style="margin-bottom: 0.75rem;"><?= $e($home['worked_example']['eyebrow']) ?></span>
      <h2 id="worked-example-heading"><?= $e($home['worked_example']['headline']) ?></h2>
      <p class="lead" style="margin-top: 0.9rem;"><?= $e($home['worked_example']['summary']) ?></p>
      <div class="cta-row" style="margin-top: 1.5rem;">
        <a class="btn btn--secondary-light" href="<?= $e($home['worked_example']['href']) ?>">
          <?= $e($home['worked_example']['cta_label']) ?>
        </a>
        <a class="card__link" href="/work">See all worked examples <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>

    <div style="display: grid; gap: 1rem;">
      <?= $view->partial('sample-recommendation', ['showLink' => true]) ?>
      <div class="chart-card" role="figure" aria-labelledby="home-chart-title">
        <div class="chart-card__header">
          <strong id="home-chart-title" style="font-size: 0.95rem;">Weeks of stock cover before transfer</strong>
          <span class="badge badge--sample">Sample data</span>
        </div>
        <div class="chart-bars">
          <div class="chart-bar-row">
            <div class="chart-bar-row__label">
              <span>Store A (2 pairs &divide; 7/wk)</span>
              <span>0.3 weeks cover</span>
            </div>
            <div class="chart-bar-track">
              <div class="chart-bar-fill chart-bar-fill--warn" style="width: 6%;"></div>
            </div>
          </div>
          <div class="chart-bar-row">
            <div class="chart-bar-row__label">
              <span>Store B (20 pairs &divide; 4/wk)</span>
              <span>5.0 weeks cover</span>
            </div>
            <div class="chart-bar-track">
              <div class="chart-bar-fill chart-bar-fill--lime" style="width: 100%;"></div>
            </div>
          </div>
        </div>
        <p class="chart-card__takeaway">
          Takeaway: Moving 5 pairs brings Store A to 1.0 week of cover while Store B retains 3.75 weeks of reserve stock.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="engagement-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">How An Engagement Works</span>
      <h2 id="engagement-heading">Start with clarity, validate in a pilot, then own it</h2>
      <p>Each stage ends with an explicit review gate so your team never commits blindly.</p>
    </div>

    <div class="grid grid--3">
      <?php foreach ($home['engagement_stages'] as $stage): ?>
        <article class="card">
          <div class="card__meta">
            <span class="step-num">STAGE <?= $e($stage['stage']) ?></span>
            <span>&middot;</span>
            <span><?= $e($stage['timing']) ?></span>
          </div>
          <h3><?= $e($stage['name']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($stage['summary']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <div style="margin-top: 1.5rem;">
      <a class="card__link" href="/how-we-work">Explore deliverables, commercial model, and decision gates <span aria-hidden="true">&rarr;</span></a>
    </div>
  </div>
</section>

<section class="section section--warm" aria-labelledby="insights-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Insights</span>
      <h2 id="insights-heading">Guides for operations, data, and planning teams</h2>
      <p>Clear definitions and checklists you can put to work right away.</p>
    </div>

    <div class="grid grid--3">
      <?php foreach ($articles as $article): ?>
        <article class="card">
          <div class="card__meta">
            <span><?= $e($article['category']) ?></span>
            <span>&middot;</span>
            <span><?= $e($article['reading_time']) ?></span>
          </div>
          <h3><?= $e($article['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($article['takeaway']) ?></p>
          <div class="card__footer">
            <a class="card__link" href="/insights/<?= $e($article['slug']) ?>">
              Read article <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= $view->partial('cta-band', [
    'headline' => $home['final_cta']['headline'],
    'supporting' => $home['final_cta']['supporting'],
    'primary' => $home['final_cta']['primary_cta'],
    'secondary' => $home['final_cta']['secondary_cta'],
]) ?>
