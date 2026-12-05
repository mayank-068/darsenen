<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $site
 * @var array $meta
 * @var string $currentPath
 * @var string $content
 */
$e = static fn (?string $v): string => View::e($v);
$navItems = $site['nav'] ?? [];
$isCurrent = static function (string $href) use ($currentPath): bool {
    if ($href === '/') {
        return $currentPath === '/';
    }
    return $currentPath === $href || str_starts_with($currentPath, $href . '/');
};
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $e($meta['title']) ?></title>
  <meta name="description" content="<?= $e($meta['description']) ?>">
  <meta name="robots" content="<?= $e($meta['robots']) ?>">
  <link rel="canonical" href="<?= $e($meta['canonical']) ?>">

  <meta property="og:type" content="<?= $e($meta['og_type']) ?>">
  <meta property="og:site_name" content="<?= $e($site['brand']['name']) ?>">
  <meta property="og:title" content="<?= $e($meta['title']) ?>">
  <meta property="og:description" content="<?= $e($meta['description']) ?>">
  <meta property="og:url" content="<?= $e($meta['canonical']) ?>">
  <meta property="og:image" content="<?= $e($meta['og_image']) ?>">
  <meta property="og:image:alt" content="<?= $e($meta['og_image_alt']) ?>">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= $e($meta['title']) ?>">
  <meta name="twitter:description" content="<?= $e($meta['description']) ?>">
  <meta name="twitter:image" content="<?= $e($meta['og_image']) ?>">

  <link rel="icon" href="<?= $e($view->asset('assets/images/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="icon" href="<?= $e($view->asset('assets/images/favicon.png')) ?>" type="image/png" sizes="192x192">
  <link rel="apple-touch-icon" href="<?= $e($view->asset('assets/images/apple-touch-icon.png')) ?>">

  <link rel="preload" href="/assets/fonts/geist-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/inter-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= $e($view->asset('assets/css/styles.css')) ?>">

  <?php if (!empty($meta['schemas']) && is_array($meta['schemas'])): ?>
    <?php foreach ($meta['schemas'] as $schema): ?>
      <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <header class="site-header">
    <div class="container site-header__inner">
      <a class="wordmark" href="/" aria-label="Darsenne home">
        <svg width="26" height="26" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
          <rect width="64" height="64" rx="14" fill="#122929"/>
          <path d="M18 16h15c10.5 0 17 6.2 17 16s-6.5 16-17 16H18V16zm8 7.5v17h6.8c5.8 0 9.4-3.2 9.4-8.5s-3.6-8.5-9.4-8.5H26z" fill="#F8F7F2"/>
          <circle cx="48" cy="16" r="5" fill="#C9F36A"/>
        </svg>
        <span>Darsenne</span>
      </a>

      <nav class="desktop-nav" aria-label="Primary">
        <ul class="desktop-nav__list">
          <?php foreach ($navItems as $idx => $item): ?>
            <?php $hasChildren = !empty($item['children']); ?>
            <?php $active = $isCurrent($item['href']); ?>
            <?php if (!$hasChildren && $item['label'] === 'About') { $hasChildren = true; } ?>
            <?php if ($hasChildren): ?>
              <?php
                $isChildActive = $active;
                foreach ($item['children'] as $child) {
                    if ($isCurrent($child['href'])) {
                        $isChildActive = true;
                    }
                }
              ?>
              <li class="desktop-nav__item" data-dropdown-item>
                <button
                  type="button"
                  class="desktop-nav__trigger"
                  data-dropdown-trigger
                  aria-expanded="false"
                  aria-controls="nav-menu-<?= (int) $idx ?>"
                  <?= $isChildActive ? 'aria-current="page"' : '' ?>
                >
                  <span><?= $e($item['label']) ?></span>
                  <svg class="desktop-nav__chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
                <ul class="desktop-nav__menu" id="nav-menu-<?= (int) $idx ?>">
                  <?php foreach ($item['children'] as $child): ?>
                    <li>
                      <a class="desktop-nav__sublink" href="<?= $e($child['href']) ?>" <?= $currentPath === $child['href'] ? 'aria-current="page"' : '' ?>>
                        <span class="desktop-nav__sublabel"><?= $e($child['label']) ?></span>
                        <?php if (!empty($child['desc'])): ?>
                          <span class="desktop-nav__subdesc"><?= $e($child['desc']) ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </li>
            <?php else: ?>
              <li class="desktop-nav__item">
                <a class="desktop-nav__link" href="<?= $e($item['href']) ?>" <?= $active ? 'aria-current="page"' : '' ?>>
                  <?= $e($item['label']) ?>
                </a>
              </li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="cta-row">
        <a class="btn btn--primary btn--sm header-cta" href="/contact">Discuss a project</a>
        <button
          type="button"
          class="mobile-toggle"
          data-mobile-toggle
          aria-expanded="false"
          aria-controls="mobile-drawer"
          aria-label="Open navigation menu"
        >
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span>Menu</span>
        </button>
      </div>
    </div>

    <details class="mobile-nojs-nav">
      <summary>Navigation</summary>
      <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/services">Services</a></li>
        <li><a href="/industries">Industries</a></li>
        <li><a href="/work">Work</a></li>
        <li><a href="/insights">Insights</a></li>
        <li><a href="/about">About</a></li>
        <li><a href="/how-we-work">How We Work</a></li>
        <li><a href="/data-handling">Data Handling</a></li>
        <li><a href="/careers">Careers</a></li>
        <li><a href="/contact">Discuss a project</a></li>
      </ul>
    </details>
  </header>

  <div class="mobile-drawer" id="mobile-drawer" role="dialog" aria-modal="true" aria-label="Site navigation" hidden>
    <div class="mobile-drawer__backdrop" data-mobile-backdrop></div>
    <div class="mobile-drawer__panel">
      <div class="mobile-drawer__top">
        <a class="wordmark" href="/" aria-label="Darsenne home">
          <span>Darsenne</span>
        </a>
        <button type="button" class="mobile-drawer__close" data-mobile-close aria-label="Close navigation menu">&times;</button>
      </div>

      <nav class="mobile-drawer__nav" aria-label="Mobile navigation">
        <?php foreach ($navItems as $item): ?>
          <div>
            <?php if (!empty($item['children'])): ?>
              <div class="mobile-drawer__group-title"><?= $e($item['label']) ?></div>
              <ul class="mobile-drawer__links">
                <?php foreach ($item['children'] as $child): ?>
                  <li>
                    <a href="<?= $e($child['href']) ?>" <?= $currentPath === $child['href'] ? 'aria-current="page"' : '' ?>>
                      <?= $e($child['label']) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <ul class="mobile-drawer__links">
                <li>
                  <a href="<?= $e($item['href']) ?>" <?= $isCurrent($item['href']) ? 'aria-current="page"' : '' ?>>
                    <?= $e($item['label']) ?>
                  </a>
                </li>
              </ul>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>

        <div>
          <a class="btn btn--primary" style="width:100%;" href="/contact">Discuss a project</a>
        </div>
      </nav>
    </div>
  </div>

  <main id="main-content" tabindex="-1">
    <?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="site-footer__grid">
        <div class="site-footer__brand">
          <a class="wordmark" href="/" style="color: #F8F7F2;">
            <svg width="24" height="24" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
              <rect width="64" height="64" rx="14" fill="#1C3B3B"/>
              <path d="M18 16h15c10.5 0 17 6.2 17 16s-6.5 16-17 16H18V16zm8 7.5v17h6.8c5.8 0 9.4-3.2 9.4-8.5s-3.6-8.5-9.4-8.5H26z" fill="#F8F7F2"/>
              <circle cx="48" cy="16" r="5" fill="#C9F36A"/>
            </svg>
            <span>Darsenne</span>
          </a>
          <p><?= $e($site['brand']['tagline']) ?></p>
        </div>

        <div>
          <div class="site-footer__heading">Services</div>
          <ul class="site-footer__list">
            <li><a href="/services">All Services</a></li>
            <li><a href="/services/data-engineering">Data Engineering</a></li>
            <li><a href="/services/reporting-bi">Reporting &amp; BI</a></li>
            <li><a href="/services/inventory-planning">Inventory Planning</a></li>
            <li><a href="/services/managed-analytics">Managed Analytics</a></li>
          </ul>
        </div>

        <div>
          <div class="site-footer__heading">Industries &amp; Work</div>
          <ul class="site-footer__list">
            <li><a href="/industries">Industries</a></li>
            <li><a href="/industries/retail">Retail</a></li>
            <li><a href="/industries/consumer-goods">Consumer Goods</a></li>
            <li><a href="/work">Worked Examples</a></li>
            <li><a href="/insights">Insights</a></li>
          </ul>
        </div>

        <div>
          <div class="site-footer__heading">Company &amp; Support</div>
          <ul class="site-footer__list">
            <li><a href="/about">About</a></li>
            <li><a href="/how-we-work">How We Work</a></li>
            <li><a href="/data-handling">Data Handling</a></li>
            <li><a href="/careers">Careers</a></li>
            <li><a href="/contact">Contact</a></li>
            <li><a href="/client-support">Client Support</a></li>
            <li><a href="/privacy">Privacy</a></li>
          </ul>
        </div>
      </div>

      <div class="site-footer__bottom">
        <span>&copy; <?= date('Y') ?> Darsenne. All rights reserved.</span>
        <span>Retail &amp; Consumer Goods Data Consulting</span>
      </div>
    </div>
  </footer>

  <script src="<?= $e($view->asset('assets/js/site.js')) ?>" defer></script>
</body>
</html>
