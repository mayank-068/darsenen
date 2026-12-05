<?php
declare(strict_types=1);

return [
    'index' => [
        'meta' => [
            'title' => 'Industries | Darsenne',
            'description' => 'Data, reporting, and inventory planning tailored to multi-store retailers and consumer goods brands.',
        ],
        'eyebrow' => 'Industries',
        'headline' => 'Built around the operational decisions retail and consumer brands make every week.',
        'supporting' => 'Different business models fail at different points in the supply chain. Choose your sector below to see the exact files, bottlenecks, and planning workflows we address.',
    ],

    'items' => [
        'retail' => [
            'slug' => 'retail',
            'title' => 'Retail',
            'meta_title' => 'Retail Analytics & Replenishment | Darsenne',
            'meta_description' => 'See where stock is needed before the shelf is empty. Store-level stock gaps, size curves, inter-store transfers, and weekly reporting.',
            'headline' => 'See where stock is needed before the shelf is empty.',
            'supporting' => 'Multi-store footwear, apparel, and specialty retailers rarely suffer from a simple lack of total inventory—they suffer from having the wrong sizes and SKUs in the wrong stores.',
            'image' => [
                'slug' => 'retail-shelves',
                'alt' => 'Minimalist oak and steel retail display shelves stocked with leather sneakers and folded knitwear.',
                'caption' => 'Keeping core sizes visible on the sales floor requires store-by-store stock accuracy.',
            ],
            'challenges' => [
                [
                    'title' => 'Store-level stock gaps',
                    'body' => 'High-footfall stores run dry mid-week while slower stores hold 6 to 8 weeks of cover on the exact same item.',
                ],
                [
                    'title' => 'Size-level visibility',
                    'body' => 'Style-level totals hide broken size runs. A store showing 12 pairs on hand can still be out of its two fastest sizes.',
                ],
                [
                    'title' => 'Product transfers vs. reorders',
                    'body' => 'Planners need a repeatable way to decide when moving stock between branches beats placing a slow vendor purchase order.',
                ],
                [
                    'title' => 'Weekly reporting clarity',
                    'body' => 'Store managers and buyers need one reconciled view of net sales, returns, stock cover, and open transit stock.',
                ],
            ],
            'decisions' => [
                'Which stores will stock out of top-selling sizes within the current lead-time window?',
                'Which donor branches have enough reserve cover to transfer stock safely?',
                'Which slow-selling SKUs are actually constrained by missing sizes rather than low demand?',
                'Are store POS stock balances trustworthy enough to drive automated alerts?',
            ],
            'example_link' => [
                'label' => 'See the worked footwear replenishment example',
                'href' => '/work/footwear-replenishment',
                'note' => 'Illustrative example showing Store A vs. Store B size balances and a 5-pair transfer proposal.',
            ],
            'cta' => [
                'label' => 'Discuss a Retail project',
                'href' => '/contact?industry=retail&service=inventory-planning',
            ],
        ],

        'consumer-goods' => [
            'slug' => 'consumer-goods',
            'title' => 'Consumer Goods',
            'meta_title' => 'Consumer Goods Analytics & Distributor Reporting | Darsenne',
            'meta_description' => 'Know what sold, where it sold, and what to plan next. Consolidate distributor reporting, map SKU codes, and separate shipments from sell-through.',
            'headline' => 'Know what sold, where it sold, and what to plan next.',
            'supporting' => 'Consumer brands selling through distributors, modern trade, and regional stockists often wait weeks for fragmented Excel files—making it hard to separate factory shipments from true consumer sell-through.',
            'image' => [
                'slug' => 'dispatch-area',
                'alt' => 'Distribution warehouse dispatch bay with sealed shipping cartons stacked on wooden pallets.',
                'caption' => 'Separating primary dispatch volume from downstream distributor sell-through prevents channel overstocking.',
            ],
            'challenges' => [
                [
                    'title' => 'Inconsistent distributor files',
                    'body' => 'Every regional partner exports CSVs or spreadsheets with different column headers, date formats, and pack-size units.',
                ],
                [
                    'title' => 'Unmapped product codes',
                    'body' => 'Distributors maintain internal item codes or shorthand product names that fail to join cleanly to your ERP master catalog.',
                ],
                [
                    'title' => 'Primary shipments vs. secondary sales',
                    'body' => 'Tracking only invoices into a distributor hides stock piling up in channel warehouses until orders suddenly freeze.',
                ],
                [
                    'title' => 'Late or missing feeds',
                    'body' => 'When one territory reports three days late, consolidated brand totals drop artificially unless provisional numbers are flagged.',
                ],
            ],
            'decisions' => [
                'How did true secondary sell-through compare against primary dispatches by region this week?',
                'Which distributor feeds arrived late, failed validation, or introduced unmapped SKU codes?',
                'Where is channel inventory building up ahead of demand—and where is stock running thin?',
                'Which channel-level forecasts should guide next month’s production and allocation plan?',
            ],
            'example_link' => [
                'label' => 'See the worked distributor reporting example',
                'href' => '/work/distributor-sales-reporting',
                'note' => 'Illustrative example showing SKU mapping, shipment vs. sell-through reconciliation, and late-feed flagging.',
            ],
            'cta' => [
                'label' => 'Discuss a Consumer Goods project',
                'href' => '/contact?industry=consumer-goods&service=reporting-bi',
            ],
        ],
    ],
];
