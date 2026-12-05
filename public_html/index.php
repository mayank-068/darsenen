<?php
declare(strict_types=1);

define('DARSENNE_PUBLIC_DIR', __DIR__);

$app = require dirname(__DIR__) . '/private/bootstrap.php';

use Darsenne\Router;
use Darsenne\Seo;
use Darsenne\View;

/** @var View $view */
$view = $app['view'];
$siteConfig = $app['siteConfig'];
$careersConfig = $app['careersConfig'];
$appConfig = $app['appConfig'];
$inquiryService = $app['inquiryService'];
$privateDir = $app['privateDir'];

$homeContent = require $privateDir . '/content/home.php';
$servicesContent = require $privateDir . '/content/services.php';
$industriesContent = require $privateDir . '/content/industries.php';
$workContent = require $privateDir . '/content/work.php';
$insightsContent = require $privateDir . '/content/insights.php';
$companyContent = require $privateDir . '/content/company.php';
$legalContent = require $privateDir . '/content/legal.php';

$origin = rtrim((string) ($appConfig['canonical_origin'] ?? $siteConfig['brand']['canonical_origin']), '/');
$requestPath = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?? '/');

$renderPage = static function (string $template, array $data, array $pageMeta, array $breadcrumbs = []) use ($view, $siteConfig, $appConfig, $requestPath): void {
    $currentPath = $requestPath === '/' ? '/' : '/' . trim($requestPath, '/');
    $schemas = $pageMeta['schemas'] ?? [];
    if ($breadcrumbs !== []) {
        $schemas[] = Seo::breadcrumbSchema(
            (string) ($appConfig['canonical_origin'] ?? $siteConfig['brand']['canonical_origin']),
            $breadcrumbs
        );
    }
    $pageMeta['schemas'] = $schemas;
    $meta = Seo::buildMeta($pageMeta, $siteConfig, $appConfig, $currentPath);

    echo $view->render($template, array_merge($data, [
        'meta' => $meta,
        'currentPath' => $currentPath,
        'breadcrumbs' => $breadcrumbs,
    ]));
};

$router = new Router();

// Home
$router->add('/', static function () use ($renderPage, $homeContent, $insightsContent, $origin, $siteConfig): void {
    $renderPage('pages/home', [
        'home' => $homeContent,
        'articles' => $insightsContent['articles'],
    ], [
        'title' => $homeContent['meta']['title'],
        'description' => $homeContent['meta']['description'],
        'schemas' => [Seo::organizationSchema($origin, $siteConfig['brand']['description'])],
    ]);
});

// Services
$router->add('/services', static function () use ($renderPage, $servicesContent): void {
    $renderPage('pages/services-index', [
        'services' => $servicesContent,
    ], $servicesContent['index']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Services'],
    ]);
});

foreach ($servicesContent['items'] as $slug => $service) {
    $router->add('/services/' . $slug, static function () use ($renderPage, $service): void {
        $renderPage('pages/service-detail', [
            'service' => $service,
        ], [
            'title' => $service['meta_title'],
            'description' => $service['meta_description'],
        ], [
            ['label' => 'Home', 'href' => '/'],
            ['label' => 'Services', 'href' => '/services'],
            ['label' => $service['title']],
        ]);
    });
}

// Industries
$router->add('/industries', static function () use ($renderPage, $industriesContent): void {
    $renderPage('pages/industries-index', [
        'industries' => $industriesContent,
    ], $industriesContent['index']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Industries'],
    ]);
});

foreach ($industriesContent['items'] as $slug => $industry) {
    $router->add('/industries/' . $slug, static function () use ($renderPage, $industry): void {
        $renderPage('pages/industry-detail', [
            'industry' => $industry,
        ], [
            'title' => $industry['meta_title'],
            'description' => $industry['meta_description'],
            'og_image' => '/assets/images/' . $industry['image']['slug'] . '-1280.jpg',
        ], [
            ['label' => 'Home', 'href' => '/'],
            ['label' => 'Industries', 'href' => '/industries'],
            ['label' => $industry['title']],
        ]);
    });
}

// Work
$router->add('/work', static function () use ($renderPage, $workContent): void {
    $renderPage('pages/work-index', [
        'work' => $workContent,
    ], $workContent['index']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Work'],
    ]);
});

foreach ($workContent['examples'] as $slug => $example) {
    $router->add('/work/' . $slug, static function () use ($renderPage, $example): void {
        $renderPage('pages/work-detail', [
            'example' => $example,
        ], [
            'title' => $example['meta_title'],
            'description' => $example['meta_description'],
            'og_image' => '/assets/images/' . $example['image']['slug'] . '-1280.jpg',
        ], [
            ['label' => 'Home', 'href' => '/'],
            ['label' => 'Work', 'href' => '/work'],
            ['label' => $example['title']],
        ]);
    });
}

// Insights
$router->add('/insights', static function () use ($renderPage, $insightsContent): void {
    $renderPage('pages/insights-index', [
        'insights' => $insightsContent,
    ], $insightsContent['index']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Insights'],
    ]);
});

foreach ($insightsContent['articles'] as $slug => $article) {
    $router->add('/insights/' . $slug, static function () use ($renderPage, $article, $insightsContent, $origin): void {
        $renderPage('pages/insight-detail', [
            'article' => $article,
            'allArticles' => $insightsContent['articles'],
        ], [
            'title' => $article['meta_title'],
            'description' => $article['meta_description'],
            'og_type' => 'article',
            'schemas' => [Seo::articleSchema($origin, $article)],
        ], [
            ['label' => 'Home', 'href' => '/'],
            ['label' => 'Insights', 'href' => '/insights'],
            ['label' => $article['title']],
        ]);
    });
}

// Company
$router->add('/about', static function () use ($renderPage, $companyContent): void {
    $renderPage('pages/about', [
        'company' => $companyContent,
    ], $companyContent['about']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'About'],
    ]);
});

$router->add('/how-we-work', static function () use ($renderPage, $companyContent): void {
    $renderPage('pages/how-we-work', [
        'company' => $companyContent,
    ], $companyContent['how_we_work']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'About', 'href' => '/about'],
        ['label' => 'How We Work'],
    ]);
});

$router->add('/data-handling', static function () use ($renderPage, $companyContent): void {
    $renderPage('pages/data-handling', [
        'company' => $companyContent,
    ], $companyContent['data_handling']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'About', 'href' => '/about'],
        ['label' => 'Data Handling'],
    ]);
});

// Careers
$router->add('/careers', static function () use ($renderPage, $companyContent, $careersConfig): void {
    $renderPage('pages/careers', [
        'company' => $companyContent,
        'careers' => $careersConfig,
    ], $companyContent['careers']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Careers'],
    ]);
});

$router->add('/careers/business-operations-intern', static function () use ($renderPage, $companyContent, $careersConfig, $origin): void {
    $role = $careersConfig['roles']['business-operations-intern'];
    $isOpen = !empty($role['is_open']);
    $titleSuffix = $isOpen ? 'Remote Internship' : 'Applications Closed';
    $desc = $isOpen
        ? 'Remote 6-month Business Operations Intern – Data & Reporting at Darsenne. Part-time, 15 hours/week with flexible academic schedule, ₹10,000/month stipend.'
        : 'Applications are currently closed for Business Operations Intern – Data & Reporting (Remote) at Darsenne.';

    $schemas = $isOpen ? [Seo::jobPostingSchema($origin, $role)] : [];

    $renderPage('pages/job-detail', [
        'company' => $companyContent,
        'careers' => $careersConfig,
    ], [
        'title' => $role['title'] . ' (' . $titleSuffix . ') | Darsenne',
        'description' => $desc,
        'schemas' => $schemas,
    ], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Careers', 'href' => '/careers'],
        ['label' => $role['title']],
    ]);
});

// Contact
$router->add('/contact', static function () use ($renderPage, $legalContent, $siteConfig, $careersConfig, $inquiryService): void {
    $allowedTabs = ['project', 'partnership', 'recruiting', 'privacy'];
    $requestedTab = (string) ($_POST['inquiry_type'] ?? $_GET['tab'] ?? 'project');
    $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'project';

    $prefillService = (string) ($_GET['service'] ?? '');
    $prefillIndustry = (string) ($_GET['industry'] ?? '');
    if (!array_key_exists($prefillService, $siteConfig['services_options'])) {
        $prefillService = '';
    }
    if (!array_key_exists($prefillIndustry, $siteConfig['industries_options'])) {
        $prefillIndustry = '';
    }

    $old = [
        'full_name' => '',
        'email' => '',
        'company' => '',
        'service' => $prefillService,
        'industry' => $prefillIndustry,
        'project_ref' => '',
        'message' => '',
    ];
    $errors = [];
    $submissionResult = null;

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $submissionResult = $inquiryService->submit($activeTab, $_POST, '/contact?tab=' . $activeTab);
        if (($submissionResult['status'] ?? '') !== 'success') {
            $old = $submissionResult['old'] ?? $old;
            $errors = $submissionResult['errors'] ?? [];
            http_response_code(($submissionResult['status'] ?? '') === 'unavailable' ? 503 : 422);
        }
    }

    $renderPage('pages/contact', [
        'legal' => $legalContent,
        'activeTab' => $activeTab,
        'isAvailable' => $inquiryService->isIntakeAvailable($activeTab),
        'submissionResult' => $submissionResult,
        'csrfToken' => $inquiryService->ensureCsrfToken(),
        'submissionToken' => $inquiryService->issueSubmissionToken($activeTab),
        'old' => $old,
        'errors' => $errors,
        'careers' => $careersConfig,
    ], $legalContent['contact']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Contact'],
    ]);
});

// Client Support
$router->add('/client-support', static function () use ($renderPage, $legalContent, $inquiryService): void {
    $old = [
        'full_name' => '',
        'email' => '',
        'company' => '',
        'service' => '',
        'industry' => '',
        'project_ref' => '',
        'message' => '',
    ];
    $errors = [];
    $submissionResult = null;

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $submissionResult = $inquiryService->submit('support', $_POST, '/client-support');
        if (($submissionResult['status'] ?? '') !== 'success') {
            $old = $submissionResult['old'] ?? $old;
            $errors = $submissionResult['errors'] ?? [];
            http_response_code(($submissionResult['status'] ?? '') === 'unavailable' ? 503 : 422);
        }
    }

    $renderPage('pages/client-support', [
        'legal' => $legalContent,
        'isAvailable' => $inquiryService->isIntakeAvailable('support'),
        'submissionResult' => $submissionResult,
        'csrfToken' => $inquiryService->ensureCsrfToken(),
        'submissionToken' => $inquiryService->issueSubmissionToken('support'),
        'old' => $old,
        'errors' => $errors,
    ], $legalContent['client_support']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Client Support'],
    ]);
});

// Privacy
$router->add('/privacy', static function () use ($renderPage, $legalContent): void {
    $renderPage('pages/privacy', [
        'legal' => $legalContent,
    ], $legalContent['privacy']['meta'], [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Privacy'],
    ]);
});

// robots.txt
$router->add('/robots.txt', static function () use ($appConfig, $origin): void {
    header('Content-Type: text/plain; charset=utf-8');
    if (($appConfig['env'] ?? 'production') !== 'production') {
        echo "User-agent: *\nDisallow: /\n";
        return;
    }
    echo "User-agent: *\nAllow: /\nSitemap: {$origin}/sitemap.xml\n";
});

// sitemap.xml
$router->add('/sitemap.xml', static function () use ($origin, $servicesContent, $industriesContent, $workContent, $insightsContent): void {
    header('Content-Type: application/xml; charset=utf-8');
    $paths = [
        '/',
        '/services',
    ];
    foreach (array_keys($servicesContent['items']) as $s) {
        $paths[] = '/services/' . $s;
    }
    $paths[] = '/industries';
    foreach (array_keys($industriesContent['items']) as $i) {
        $paths[] = '/industries/' . $i;
    }
    $paths[] = '/work';
    foreach (array_keys($workContent['examples']) as $w) {
        $paths[] = '/work/' . $w;
    }
    $paths[] = '/insights';
    foreach (array_keys($insightsContent['articles']) as $a) {
        $paths[] = '/insights/' . $a;
    }
    $paths[] = '/about';
    $paths[] = '/how-we-work';
    $paths[] = '/data-handling';
    $paths[] = '/careers';
    $paths[] = '/careers/business-operations-intern';
    $paths[] = '/contact';
    $paths[] = '/client-support';
    $paths[] = '/privacy';

    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach ($paths as $p) {
        $loc = $origin . ($p === '/' ? '/' : $p);
        echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc></url>\n";
    }
    echo "</urlset>\n";
});

// 404 Handler
$router->setNotFound(static function () use ($renderPage, $legalContent): void {
    http_response_code(404);
    $renderPage('pages/404', [
        'legal' => $legalContent,
    ], array_merge($legalContent['not_found']['meta'], ['noindex' => true]));
});

try {
    $router->dispatch($requestPath);
} catch (\Throwable $e) {
    error_log('[Darsenne App] Unhandled error on ' . $requestPath);
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Temporary Error | Darsenne</title></head><body style="font-family:system-ui,sans-serif;padding:2rem;background:#F8F7F2;color:#122929;"><h1>Something went wrong</h1><p>Please try again shortly or return to the <a href="/">home page</a>.</p></body></html>';
}
