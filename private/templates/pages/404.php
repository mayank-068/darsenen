<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var array $legal
 */
$e = static fn (?string $v): string => View::e($v);
$nf = $legal['not_found'];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <div class="page-header__inner">
      <span class="eyebrow"><?= $e($nf['eyebrow']) ?></span>
      <h1><?= $e($nf['headline']) ?></h1>
      <p class="lead"><?= $e($nf['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid--4">
      <article class="card">
        <h3>Home</h3>
        <p style="color: var(--text-secondary);">Return to the Darsenne overview and sample planning workflow.</p>
        <div class="card__footer"><a class="card__link" href="/">Go to Home &rarr;</a></div>
      </article>
      <article class="card">
        <h3>Services</h3>
        <p style="color: var(--text-secondary);">Explore Data Engineering, Reporting &amp; BI, Inventory Planning, and Managed Analytics.</p>
        <div class="card__footer"><a class="card__link" href="/services">Explore Services &rarr;</a></div>
      </article>
      <article class="card">
        <h3>Careers</h3>
        <p style="color: var(--text-secondary);">View the Business Operations Intern – Data &amp; Reporting opportunity.</p>
        <div class="card__footer"><a class="card__link" href="/careers">View Careers &rarr;</a></div>
      </article>
      <article class="card">
        <h3>Contact</h3>
        <p style="color: var(--text-secondary);">Start a project inquiry or reach our team directly.</p>
        <div class="card__footer"><a class="card__link" href="/contact">Open Contact &rarr;</a></div>
      </article>
    </div>
  </div>
</section>
