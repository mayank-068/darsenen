<?php
declare(strict_types=1);

return [
    'index' => [
        'meta' => [
            'title' => 'Work & Illustrative Examples | Darsenne',
            'description' => 'Worked retail replenishment and distributor sales reporting examples showing inputs, sample outputs, planner review, and evaluation.',
        ],
        'eyebrow' => 'Work & Examples',
        'headline' => 'How Darsenne structures real planning and reporting workflows.',
        'supporting' => 'Because client data is confidential and we do not publish unverified claims, the worked examples below use clearly labeled sample data to show exact inputs, logic, human review steps, and pilot metrics.',
    ],

    // Supports approved client case studies when available and explicitly marked approved.
    'case_studies' => [
        // Example schema for future approved client case studies:
        // [
        //     'slug' => '...',
        //     'title' => '...',
        //     'baseline' => '...',
        //     'measurement_period' => '...',
        //     'outcome' => '...',
        //     'limitations' => '...',
        //     'approval_status' => 'approved',
        // ],
    ],

    'examples' => [
        'footwear-replenishment' => [
            'slug' => 'footwear-replenishment',
            'badge' => 'Illustrative example',
            'industry' => 'Retail',
            'industry_slug' => 'retail',
            'service' => 'Inventory Planning',
            'service_slug' => 'inventory-planning',
            'title' => 'Footwear store transfer and size-level replenishment',
            'meta_title' => 'Footwear Replenishment Example | Darsenne',
            'meta_description' => 'Illustrative example: balancing UK 8 sneaker inventory between Store A and Store B using planner-reviewed transfer recommendations.',
            'summary' => 'A single popular shoe size is close to stocking out at Store A while Store B holds nearly five weeks of cover. See how weekly transfer logic prepares a recommendation for planner approval.',
            'image' => [
                'slug' => 'hero-stockroom',
                'alt' => 'Organized footwear cartons by SKU and size in a retail stockroom.',
            ],
            'problem' => 'At chain level, the retailer appears to hold 22 pairs of a core running shoe in UK Size 8 across these two branches—roughly two weeks of combined demand. Yet Store A is down to 2 pairs against a recent run rate of 7 pairs per week and will lose sales before the next supplier delivery arrives.',
            'inputs' => [
                'Store-SKU-size closing stock on hand from nightly POS inventory snapshots',
                'Trailing 4-week average weekly unit sales (adjusted for any zero-stock days)',
                'Store reserve floor rule (minimum display + fitting buffer, e.g., 2 pairs per store or agreed weeks of cover)',
                'Inter-store transit lead time (2 days) and open supplier purchase order ETA (12 days)',
            ],
            'sample_table' => [
                'caption' => 'Illustrative example — sample data for SKU: Urban Runner Low, Size UK 8',
                'headers' => ['Location', 'On Hand', 'Recent Weekly Sales', 'Weeks of Cover', 'Proposed Action', 'Post-Transfer Cover'],
                'rows' => [
                    ['Store A (High-velocity flagship)', '2 pairs', '7 pairs / wk', '0.3 weeks', 'Receive +5 pairs', '7 pairs (1.0 wk until PO arrives)'],
                    ['Store B (Neighborhood branch)', '20 pairs', '4 pairs / wk', '5.0 weeks', 'Transfer -5 pairs', '15 pairs (3.75 wks reserve kept)'],
                ],
            ],
            'human_decision' => [
                'title' => 'What the planner reviews before approving',
                'points' => [
                    'Verify Store A does not already have an unreceived transfer carton in transit.',
                    'Confirm Store B retains sufficient reserve stock (15 pairs, or 3.75 weeks of cover) for upcoming weekend trade.',
                    'Check whether transfer freight cost is justified by expected full-price margin on 5 pairs versus waiting 12 days for the vendor PO.',
                    'Approve, adjust (for example, 4 pairs instead of 5), or hold the recommendation inside the weekly sheet.',
                ],
            ],
            'evaluation' => [
                'title' => 'How a pilot measures success and trade-offs',
                'metrics' => [
                    ['Measure', 'What is tracked during an 8–12 week pilot'],
                    ['Stock availability', 'Percentage of core SKU-size-store days with at least 1 sellable unit on hand compared to baseline or matched control stores.'],
                    ['Inventory levels', 'Average weeks of cover and reduction in trapped slow-branch stock on participating lines.'],
                    ['Transfer cost vs. benefit', 'Actual inter-branch freight and store packing time logged against incremental full-price units saved from stockout.'],
                ],
                'tradeoffs' => 'Frequent small transfers increase store handling and courier costs. Setting a minimum transfer batch size (such as 4–6 pairs across styles sharing a route) and respecting store reserve floors prevents over-transferring.',
            ],
            'cta' => [
                'label' => 'Explore Inventory Planning for Retail',
                'href' => '/contact?industry=retail&service=inventory-planning',
            ],
        ],

        'distributor-sales-reporting' => [
            'slug' => 'distributor-sales-reporting',
            'badge' => 'Illustrative example',
            'industry' => 'Consumer Goods',
            'industry_slug' => 'consumer-goods',
            'service' => 'Reporting & BI',
            'service_slug' => 'reporting-bi',
            'title' => 'Consolidating inconsistent distributor sales files',
            'meta_title' => 'Distributor Sales Reporting Example | Darsenne',
            'meta_description' => 'Illustrative example: mapping inconsistent distributor SKU codes, reconciling primary vs. secondary sales, and flagging a late feed as provisional.',
            'summary' => 'A consumer brand collects weekly spreadsheets from five regional distributors with mismatched SKU labels and one late submission. See how the reporting workflow reconciles totals and marks provisional figures clearly.',
            'image' => [
                'slug' => 'dispatch-area',
                'alt' => 'Pallets of sealed corrugated shipping cartons staged in a consumer goods warehouse dispatch bay.',
            ],
            'problem' => 'Each regional distributor submits sales and stock in a different spreadsheet layout. One uses old SKU codes, another reports cases instead of individual units, and one territory frequently submits late—causing weekly brand summaries to understate demand or trigger wrong factory dispatches.',
            'inputs' => [
                'ERP primary dispatch invoices (factory shipments into each distributor)',
                'Weekly distributor secondary sales and closing stock exports (CSV/XLSX)',
                'Master SKU conversion table (distributor alias codes and units-per-case multipliers)',
                'Expected submission schedule (Monday 09:00 cutoff per distributor)',
            ],
            'sample_table' => [
                'caption' => 'Illustrative example — sample weekly distributor reconciliation (Week 48)',
                'headers' => ['Distributor', 'File Normalization', 'Primary Shipped', 'Secondary Sold', 'Closing Stock', 'Feed Status'],
                'rows' => [
                    ['Metro West', 'Converted 42 cases -> 504 units', '600 units', '504 units', '1,180 units', 'Verified (0 variance)'],
                    ['Deccan Trade', 'Mapped 3 legacy SKU aliases', '480 units', '462 units', '940 units', 'Verified (0 variance)'],
                    ['Coastal Hub', 'Standardized DD-MM-YYYY dates', '360 units', '390 units', '710 units', 'Verified (0 variance)'],
                    ['Central Supply', 'Filtered 2 duplicate invoice rows', '240 units', '215 units', '620 units', 'Verified (0 variance)'],
                    ['North Valley', 'Monday 09:00 file not received', '300 units (ERP)', 'Pending', '490 (Prior wk)', 'Flagged: Late feed'],
                ],
            ],
            'human_decision' => [
                'title' => 'What the commercial team reviews before acting',
                'points' => [
                    'Inspect the North Valley late-feed flag before comparing Week 48 total secondary volume against Week 47.',
                    'Notice that Metro West received 600 primary units while selling 504 secondary units—keeping channel stock healthy rather than overstuffed.',
                    'Follow up with North Valley operations using the automated exception summary instead of rebuilding the whole deck manually.',
                    'Lock factory dispatch increases only after provisional distributor numbers are confirmed or marked within tolerance.',
                ],
            ],
            'evaluation' => [
                'title' => 'How a pilot measures success and trade-offs',
                'metrics' => [
                    ['Measure', 'What is tracked during an 8–12 week pilot'],
                    ['Reconciliation accuracy', 'Share of distributor files tying back to submitted control totals after unit and alias conversion.'],
                    ['Analyst hours saved', 'Weekly time spent cleaning files and chasing discrepancies compared to the pre-pilot baseline.'],
                    ['Data completeness visibility', 'Zero executive reviews misled by silent missing feeds—every provisional total is explicitly labeled.'],
                ],
                'tradeoffs' => 'Strict rejection of messy distributor files can delay reports, while silent estimation hides real operational delays. Separating verified rows from clearly badged provisional rows lets commercial teams meet on time without misreading incomplete data.',
            ],
            'cta' => [
                'label' => 'Explore Reporting & BI for Consumer Goods',
                'href' => '/contact?industry=consumer-goods&service=reporting-bi',
            ],
        ],
    ],
];
