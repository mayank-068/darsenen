<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $article
 * @var array $allArticles
 * @var array $breadcrumbs
 */
$e = static fn (?string $v): string => View::e($v);
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <div class="cta-row" style="margin-bottom: 0.85rem;">
        <span class="badge badge--pine"><?= $e($article['category']) ?></span>
        <span style="font-size: 0.88rem; color: var(--text-on-dark-muted);">
          By <?= $e($article['byline']) ?> &middot; <?= $e($article['reading_time']) ?>
        </span>
      </div>
      <h1><?= $e($article['title']) ?></h1>
      <p class="lead"><?= $e($article['summary']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <article class="article-container prose">
      <div class="callout">
        <strong>Summary takeaway:</strong> <?= $e($article['takeaway']) ?>
      </div>

      <?php foreach ($article['sections'] as $sec): ?>
        <section aria-labelledby="<?= $e($sec['id']) ?>">
          <h2 id="<?= $e($sec['id']) ?>"><?= $e($sec['heading']) ?></h2>

          <?php if (!empty($sec['paragraphs'])): ?>
            <?php foreach ($sec['paragraphs'] as $p): ?>
              <p><?= $e($p) ?></p>
            <?php endforeach; ?>
          <?php endif; ?>

          <?php if (!empty($sec['bullets'])): ?>
            <ul class="check-list" style="margin-top: 0.75rem;">
              <?php foreach ($sec['bullets'] as $b): ?>
                <li><?= $e($b) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <?php if (!empty($sec['table'])): ?>
            <div class="table-wrap" style="margin-top: 1rem;">
              <table class="data-table">
                <caption><?= $e($sec['table']['caption']) ?></caption>
                <thead>
                  <tr>
                    <?php foreach ($sec['table']['headers'] as $th): ?>
                      <th scope="col"><?= $e($th) ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($sec['table']['rows'] as $row): ?>
                    <tr>
                      <?php foreach ($row as $cell): ?>
                        <td><?= $e($cell) ?></td>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>

          <?php if (!empty($sec['paragraphs_after'])): ?>
            <?php foreach ($sec['paragraphs_after'] as $pa): ?>
              <p style="margin-top: 1rem;"><?= $e($pa) ?></p>
            <?php endforeach; ?>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>

      <div class="card card--warm" style="margin-top: 1.5rem;">
        <h3>Related resources</h3>
        <ul class="check-list">
          <li>
            Service: <a href="<?= $e($article['related_service']['href']) ?>"><?= $e($article['related_service']['label']) ?></a>
          </li>
          <li>
            Worked example: <a href="<?= $e($article['related_example']['href']) ?>"><?= $e($article['related_example']['label']) ?></a>
          </li>
          <li>
            <a href="/work/distributor-sales-reporting">Distributor sales reporting example</a>
          </li>
        </ul>
      </div>
    </article>
  </div>
</section>

<section class="section section--warm" aria-labelledby="more-insights-heading">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Continue Reading</span>
      <h2 id="more-insights-heading">More from Darsenne Insights</h2>
    </div>
    <div class="grid grid--2">
      <?php foreach ($allArticles as $other): ?>
        <?php if ($other['slug'] === $article['slug']) continue; ?>
        <article class="card">
          <div class="card__meta">
            <span><?= $e($other['category']) ?></span>
            <span>&middot;</span>
            <span><?= $e($other['reading_time']) ?></span>
          </div>
          <h3><?= $e($other['title']) ?></h3>
          <p style="color: var(--text-secondary);"><?= $e($other['takeaway']) ?></p>
          <div class="card__footer">
            <a class="card__link" href="/insights/<?= $e($other['slug']) ?>">Read article <span aria-hidden="true">&rarr;</span></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
