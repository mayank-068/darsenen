<?php
declare(strict_types=1);

use Darsenne\View;

/** @var array<int, array{label: string, href?: string}> $breadcrumbs */
if (empty($breadcrumbs)) {
    return;
}
$e = static fn (?string $v): string => View::e($v);
$lastIdx = count($breadcrumbs) - 1;
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <ol class="breadcrumbs__list">
    <?php foreach ($breadcrumbs as $idx => $crumb): ?>
      <li>
        <?php if ($idx < $lastIdx && !empty($crumb['href'])): ?>
          <a href="<?= $e($crumb['href']) ?>"><?= $e($crumb['label']) ?></a>
        <?php else: ?>
          <span aria-current="page"><?= $e($crumb['label']) ?></span>
        <?php endif; ?>
      </li>
      <?php if ($idx < $lastIdx): ?>
        <li class="breadcrumbs__sep" aria-hidden="true">/</li>
      <?php endif; ?>
    <?php endforeach; ?>
  </ol>
</nav>
