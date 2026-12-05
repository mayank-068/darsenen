<?php
declare(strict_types=1);

return [
    'brand' => [
        'name' => 'Darsenne',
        'tagline' => 'Data, reporting, and inventory planning for retail and consumer brands.',
        'description' => 'Darsenne is a B2B data and analytics consulting firm for retailers and consumer goods companies. We help teams connect sales and inventory data, improve reporting, forecast demand, and make better replenishment decisions.',
        'canonical_origin' => 'https://darsenne.co.in',
        'og_image' => '/assets/images/og-default.jpg',
    ],

    'nav' => [
        [
            'label' => 'Services',
            'href' => '/services',
            'children' => [
                [
                    'label' => 'All Services',
                    'href' => '/services',
                    'desc' => 'From source feeds to weekly planning decisions.',
                ],
                [
                    'label' => 'Data Engineering',
                    'href' => '/services/data-engineering',
                    'desc' => 'Connect sales, stock, orders, and product IDs.',
                ],
                [
                    'label' => 'Reporting & BI',
                    'href' => '/services/reporting-bi',
                    'desc' => 'Weekly scorecards with reconciled totals.',
                ],
                [
                    'label' => 'Inventory Planning',
                    'href' => '/services/inventory-planning',
                    'desc' => 'Store transfers and reorder recommendations.',
                ],
                [
                    'label' => 'Managed Analytics',
                    'href' => '/services/managed-analytics',
                    'desc' => 'Monitoring, issue resolution, and reviews.',
                ],
            ],
        ],
        [
            'label' => 'Industries',
            'href' => '/industries',
            'children' => [
                [
                    'label' => 'Industries Overview',
                    'href' => '/industries',
                    'desc' => 'Compare retail and consumer goods priorities.',
                ],
                [
                    'label' => 'Retail',
                    'href' => '/industries/retail',
                    'desc' => 'Store stockouts, size curves, and transfers.',
                ],
                [
                    'label' => 'Consumer Goods',
                    'href' => '/industries/consumer-goods',
                    'desc' => 'Distributor files, primary vs. secondary sales.',
                ],
            ],
        ],
        [
            'label' => 'Work',
            'href' => '/work',
            'children' => [],
        ],
        [
            'label' => 'Insights',
            'href' => '/insights',
            'children' => [],
        ],
        [
            'label' => 'About',
            'href' => '/about',
            'children' => [
                [
                    'label' => 'About Darsenne',
                    'href' => '/about',
                    'desc' => 'How consultants, engineers, and planners collaborate.',
                ],
                [
                    'label' => 'How We Work',
                    'href' => '/how-we-work',
                    'desc' => 'Diagnostic, pilot, and handover or support.',
                ],
                [
                    'label' => 'Data Handling',
                    'href' => '/data-handling',
                    'desc' => 'Scope, access controls, processing, and handover.',
                ],
            ],
        ],
        [
            'label' => 'Careers',
            'href' => '/careers',
            'children' => [],
        ],
    ],

    'services_options' => [
        'data-engineering' => 'Data Engineering',
        'reporting-bi' => 'Reporting & BI',
        'inventory-planning' => 'Inventory Planning',
        'managed-analytics' => 'Managed Analytics',
        'not-sure' => 'Not sure yet / Diagnostic',
    ],

    'industries_options' => [
        'retail' => 'Retail',
        'consumer-goods' => 'Consumer Goods',
        'both' => 'Both Retail & Consumer Goods',
        'other' => 'Other',
    ],

    'inquiry_types' => [
        'project' => 'Project inquiry',
        'partnership' => 'Partnerships & general questions',
        'recruiting' => 'Recruiting question',
        'privacy' => 'Privacy request',
        'support' => 'Client support',
    ],
];
