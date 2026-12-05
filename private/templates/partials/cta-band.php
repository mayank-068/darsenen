<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var string $headline
 * @var string $supporting
 * @var array{label: string, href: string} $primary
 * @var ?array{label: string, href: string} $secondary
 */
$e = static fn (?string $v): string => View::e($v);
$secondary = $secondary ?? null;
?>
<section class="section dark-band" aria-labelledby="cta-band-heading">
  <div class="container">
    <div class="split-feature">
      <div>
        <span class="eyebrow">Next Step</span>
        <h2 id="cta-band-heading"><?= $e($headline) ?></h2>
        <p class="lead" style="margin-top: 0.85rem;"><?= $e($supporting) ?></p>
      </div>
      <div class="cta-row" style="justify-content: flex-start;">
        <a class="btn btn--primary" href="<?= $e($primary['href']) ?>"><?= $e($primary['label']) ?></a>
        <?php if ($secondary !== null): ?>
          <a class="btn btn--secondary-dark" href="<?= $e($secondary['href']) ?>"><?= $e($secondary['label']) ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
