<?php
declare(strict_types=1);

return [
    'meta' => [
        'title' => 'Darsenne | Retail & Consumer Goods Data, Reporting & Replenishment',
        'description' => 'Darsenne helps retailers and consumer brands connect sales and inventory data, forecast demand, and make better replenishment decisions.',
    ],

    'hero' => [
        'eyebrow' => 'Retail & Consumer Goods Analytics',
        'headline' => 'Know what to stock, where, and when.',
        'supporting' => 'Darsenne helps retailers and consumer brands connect sales and inventory data, forecast demand, and make better replenishment decisions.',
        'primary_cta' => ['label' => 'Discuss a project', 'href' => '/contact'],
        'secondary_cta' => ['label' => 'See a planning example', 'href' => '/work/footwear-replenishment'],
        'image' => [
            'slug' => 'hero-stockroom',
            'alt' => 'Rows of labeled footwear cartons stacked cleanly by SKU on dark steel stockroom shelving.',
            'caption' => 'Orderly store-level and warehouse stock visibility keeps fast-moving sizes on the shelf.',
        ],
    ],

    'problems' => [
        [
            'title' => 'Products sell out in the wrong stores',
            'summary' => 'Best-selling sizes and core SKUs run dry in high-velocity locations while identical units sit idle in slower branches.',
            'link_label' => 'Explore Inventory Planning',
            'href' => '/services/inventory-planning',
        ],
        [
            'title' => 'Sales reports disagree',
            'summary' => 'Finance, merchandising, and warehouse teams pull different numbers because product codes, store calendars, and late feeds are never reconciled.',
            'link_label' => 'Explore Data Engineering',
            'href' => '/services/data-engineering',
        ],
        [
            'title' => 'Forecasts miss local demand',
            'summary' => 'Chain-wide averages hide store-level run rates, stockout distortion, and channel sell-through shifts until margins are already hit.',
            'link_label' => 'Explore Reporting & BI',
            'href' => '/services/reporting-bi',
        ],
    ],

    'services_overview' => [
        [
            'slug' => 'data-engineering',
            'title' => 'Data Engineering',
            'receives' => 'A reconciled data foundation linking POS, stock, purchase orders, and master SKUs with automated missing-feed alerts.',
            'href' => '/services/data-engineering',
        ],
        [
            'slug' => 'reporting-bi',
            'title' => 'Reporting & BI',
            'receives' => 'Weekly operational scorecards with shared metric definitions, variance checks, and explicit data-completeness flags.',
            'href' => '/services/reporting-bi',
        ],
        [
            'slug' => 'inventory-planning',
            'title' => 'Inventory Planning',
            'receives' => 'Actionable weekly transfer and reorder sheets for planners, calibrated to lead times, reserve stock, and store demand.',
            'href' => '/services/inventory-planning',
        ],
        [
            'slug' => 'managed-analytics',
            'title' => 'Managed Analytics',
            'receives' => 'Ongoing feed monitoring, rapid issue triage, and monthly review cadence backed by an agreed support scope.',
            'href' => '/services/managed-analytics',
        ],
    ],

    'industries' => [
        [
            'slug' => 'retail',
            'title' => 'Retail',
            'headline' => 'Store-by-store availability without excess markdowns',
            'decisions' => [
                'Which stores need an urgent size replenishment before the weekend',
                'Where inter-store transfers beat waiting on a new vendor purchase order',
                'Which stockouts are distorting historical demand averages',
            ],
            'href' => '/industries/retail',
            'cta_label' => 'Retail capabilities',
        ],
        [
            'slug' => 'consumer-goods',
            'title' => 'Consumer Goods',
            'headline' => 'Clearer sell-through across fragmented distributor files',
            'decisions' => [
                'How primary shipments into distributors compare with secondary sales out',
                'Which distributor feeds arrived late or used unmapped SKU codes',
                'Which regional channels require production or allocation adjustments',
            ],
            'href' => '/industries/consumer-goods',
            'cta_label' => 'Consumer goods capabilities',
        ],
    ],

    'worked_example' => [
        'eyebrow' => 'Illustrative example — sample data',
        'headline' => 'The chain has stock. One store is still about to run out.',
        'summary' => 'Aggregate chain inventory often looks healthy on paper while a single store loses full-price sales on its fastest size. Darsenne surfaces store-level imbalances as a clear, planner-reviewed transfer proposal.',
        'cta_label' => 'Inspect the full footwear example',
        'href' => '/work/footwear-replenishment',
    ],

    'engagement_stages' => [
        [
            'stage' => '01',
            'name' => 'Diagnose',
            'timing' => 'Typically 2–3 weeks',
            'summary' => 'Audit source exports, map key IDs, quantify reporting gaps, and agree on the single highest-value planning decision to fix first.',
        ],
        [
            'stage' => '02',
            'name' => 'Pilot',
            'timing' => 'Typically 8–12 weeks',
            'summary' => 'Build the production pipeline, scorecard, or replenishment recommendation sheet for a defined subset of SKUs and stores, and measure it against baseline.',
        ],
        [
            'stage' => '03',
            'name' => 'Handover or Support',
            'timing' => 'Ongoing',
            'summary' => 'Transfer clean documentation, SQL/code, and training to your internal team—or continue with monthly Managed Analytics monitoring.',
        ],
    ],

    'final_cta' => [
        'headline' => 'Which planning decision is hardest to make today?',
        'supporting' => 'Share where your numbers disagree or where stockouts persist. We will suggest a focused diagnostic or pilot scope.',
        'primary_cta' => ['label' => 'Discuss a project', 'href' => '/contact'],
        'secondary_cta' => ['label' => 'How we work', 'href' => '/how-we-work'],
    ],
];
