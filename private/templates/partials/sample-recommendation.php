<?php
declare(strict_types=1);

/**
 * Compact illustrative footwear recommendation card used in Home hero & worked example preview.
 */
$showLink = $showLink ?? true;
?>
<aside class="sample-rec" aria-label="Illustrative transfer recommendation">
  <div class="sample-rec__header">
    <span class="sample-rec__title">Urban Runner Low — Size UK 8</span>
    <span class="badge badge--sample">Illustrative example &middot; Sample data</span>
  </div>
  <div class="sample-rec__grid">
    <div class="sample-rec__store">
      <div class="sample-rec__store-name">Store A (At risk)</div>
      <div class="sample-rec__metric">2 pairs on hand</div>
      <div class="sample-rec__sub">7 pairs / wk recent sales</div>
    </div>
    <div class="sample-rec__store">
      <div class="sample-rec__store-name">Store B (Surplus)</div>
      <div class="sample-rec__metric">20 pairs on hand</div>
      <div class="sample-rec__sub">4 pairs / wk recent sales</div>
    </div>
  </div>
  <div class="sample-rec__action">
    <span class="sample-rec__proposal">Proposed transfer: 5 pairs (Store B &rarr; Store A)</span>
    <?php if ($showLink): ?>
      <a href="/work/footwear-replenishment">Review logic</a>
    <?php endif; ?>
  </div>
</aside>
