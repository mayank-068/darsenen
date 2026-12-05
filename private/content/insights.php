<?php
declare(strict_types=1);

return [
    'index' => [
        'meta' => [
            'title' => 'Insights | Darsenne',
            'description' => 'Practical guides for retail and consumer goods teams on inventory pilot data, measuring store stockouts, and evaluating demand forecasts.',
        ],
        'eyebrow' => 'Insights',
        'headline' => 'Practical notes on retail data, stockouts, and demand planning.',
        'supporting' => 'Written for operations leads, planners, and analysts who prefer clear definitions and worked numbers over vendor buzzwords.',
    ],

    'articles' => [
        'retail-inventory-data-checklist' => [
            'slug' => 'retail-inventory-data-checklist',
            'title' => 'What data do you need for a retail inventory pilot?',
            'meta_title' => 'What Data Do You Need for a Retail Inventory Pilot? | Darsenne',
            'meta_description' => 'Required files, essential fields, and common data gaps to resolve before launching a retail inventory replenishment pilot.',
            'byline' => 'Darsenne',
            'category' => 'Data Readiness',
            'reading_time' => '5 min read',
            'takeaway' => 'A focused inventory pilot needs four daily or weekly extracts—sales, stock on hand, open orders/transfers, and SKU-location masters—cleaned for zero-stock days and unmapped codes.',
            'summary' => 'Before testing transfer or reorder recommendations, teams often over-collect unused attributes while missing the four core files needed to calculate reliable store cover.',
            'related_service' => ['label' => 'Data Engineering', 'href' => '/services/data-engineering'],
            'related_example' => ['label' => 'Footwear replenishment example', 'href' => '/work/footwear-replenishment'],
            'sections' => [
                [
                    'id' => 'four-required-files',
                    'heading' => 'The four files every retail inventory pilot requires',
                    'paragraphs' => [
                        'You do not need a multi-year enterprise data warehouse to pilot better store replenishment. Most multi-store retailers already generate the required operational facts inside their POS and ERP systems—they just sit in separate exports.',
                        'An 8–12 week pilot for a selected category or set of stores depends on four consistent extracts covering at least 12 to 26 weeks of history (and ideally 52 weeks if seasonality matters).',
                    ],
                    'table' => [
                        'caption' => 'Required pilot extracts and minimum key fields',
                        'headers' => ['File Extract', 'Grain', 'Essential Fields', 'Why It Matters'],
                        'rows' => [
                            ['POS Sales & Returns', 'Date × Store × SKU-Size', 'transaction_date, store_id, sku_id, net_units, net_sales', 'Establishes true consumer demand after separating returns'],
                            ['Stock on Hand Snapshot', 'Date × Store × SKU-Size', 'snapshot_date, store_id, sku_id, on_hand_qty, in_transit_qty', 'Identifies stockouts and calculates current weeks of cover'],
                            ['Open Purchase Orders & Transfers', 'Order Line', 'order_id, destination_id, sku_id, open_qty, expected_date', 'Prevents double-ordering stock already on the way'],
                            ['SKU & Store Master', 'Reference Table', 'sku_id, style, size, category, store_id, store_status, cost_band', 'Joins transactions cleanly and sets reserve/min display rules'],
                        ],
                    ],
                ],
                [
                    'id' => 'key-join-fields',
                    'heading' => 'Why identifier hygiene matters more than model complexity',
                    'paragraphs' => [
                        'The fastest way for a replenishment pilot to stall is mismatched identifiers between systems. POS exports frequently record barcodes or variant SKUs, while ERP purchase orders track parent style codes or carton packs.',
                        'Before tuning any forecast formula, lock a deterministic mapping between barcode/variant SKU, parent style, size, and store code. Also document closed, newly opened, or temporarily renovated stores so inactive locations do not receive transfer proposals.',
                    ],
                ],
                [
                    'id' => 'common-data-gaps',
                    'heading' => 'Common data gaps to catch in week one',
                    'bullets' => [
                        'Missing zero-stock history: If your ERP only exports current stock balances rather than daily snapshots, you cannot tell whether zero sales last month meant low demand or an empty shelf.',
                        'Negative stock balances: Stores selling newly delivered cartons before goods-receipt is posted show negative on-hand figures that break automated cover math unless flagged.',
                        'Unlogged inter-store transfers: Informal branch-to-branch swaps recorded only on paper distort store sell-through until transfer documents are captured.',
                        'Returns mixed into gross sales: A store processing online returns at the counter can look like it had zero net demand unless returns carry a distinct transaction type.',
                    ],
                ],
                [
                    'id' => 'start-small',
                    'heading' => 'How to scope a practical pilot dataset',
                    'paragraphs' => [
                        'Rather than waiting six months to cleanse every department, begin with one high-impact category (such as core footwear or continuity basics) across 10 to 25 stores. Verify total units sold against finance summaries, confirm nightly stock snapshots are complete, and run parallel recommendations alongside planners.',
                    ],
                ],
            ],
        ],

        'measuring-store-stockouts' => [
            'slug' => 'measuring-store-stockouts',
            'title' => 'How to measure stockouts across stores without distorting demand',
            'meta_title' => 'Measuring Store Stockouts Across Stores | Darsenne',
            'meta_description' => 'Metric definitions, a worked store-day example, and rules for handling missing stock readings when tracking retail stockouts.',
            'byline' => 'Darsenne',
            'category' => 'Metrics & Reporting',
            'reading_time' => '6 min read',
            'takeaway' => 'Measure stockouts at the active SKU-store-day grain and separate confirmed zero-stock readings from missing feeds so incomplete snapshots never masquerade as stock availability.',
            'summary' => 'Chain-wide availability percentages often look deceptively high because slow stores mask empty core sizes in flagship locations—and missing stock files silently skew the denominator.',
            'related_service' => ['label' => 'Reporting & BI', 'href' => '/services/reporting-bi'],
            'related_example' => ['label' => 'Footwear replenishment example', 'href' => '/work/footwear-replenishment'],
            'sections' => [
                [
                    'id' => 'metric-definition',
                    'heading' => 'A clear metric definition for store stockouts',
                    'paragraphs' => [
                        'A useful stockout rate must be tied to the exact assortment expected to be on sale. Counting discontinued items or seasonal colors not ranged to a branch inflates stockouts; averaging across all sizes hides broken size curves.',
                        'For core continuity SKUs ranged to a store, define SKU-Store-Day Stockout Rate as: (Active SKU-store-days with closing stock <= 0 and no pending feed error) divided by (Total active SKU-store-days with valid stock readings). Report the data-completeness coverage percentage right beside it.',
                    ],
                ],
                [
                    'id' => 'worked-example',
                    'heading' => 'Worked example across four stores (sample data)',
                    'paragraphs' => [
                        'Suppose a core sneaker in UK Size 8 is ranged in 4 stores across a 7-day week (28 potential store-days). Look at what happens when Store 4 fails to send stock snapshots on Thursday and Friday:',
                    ],
                    'table' => [
                        'caption' => 'Illustrative example — 7-day stockout tracking for 1 core SKU-size',
                        'headers' => ['Store', 'Valid Reading Days', 'Zero-Stock Days', 'Missing Feed Days', 'Measured Stockout Rate'],
                        'rows' => [
                            ['Store 1', '7', '0', '0', '0.0% (0 / 7)'],
                            ['Store 2', '7', '3', '0', '42.9% (3 / 7)'],
                            ['Store 3', '7', '1', '0', '14.3% (1 / 7)'],
                            ['Store 4', '5', '2', '2 (Thu–Fri missing)', '40.0% (2 / 5 valid days; flagged)'],
                            ['Chain Summary', '26 of 28 (92.9% coverage)', '6', '2', '23.1% (6 / 26 valid days; provisional)'],
                        ],
                    ],
                    'paragraphs_after' => [
                        'Notice two critical decisions in that table. First, Store 4’s two missing days are excluded from the denominator rather than assumed to be in stock or out of stock. Second, the chain summary explicitly reports 92.9% reading coverage so planners know the 23.1% rate is provisional.',
                    ],
                ],
                [
                    'id' => 'missing-stock-readings',
                    'heading' => 'How to treat missing stock readings',
                    'bullets' => [
                        'Never treat NULL or missing snapshot rows as zero: Converting a missing file into 0 units creates fake stockout spikes whenever a store POS syncs late.',
                        'Never silently forward-fill indefinitely: Carrying yesterday’s balance forward for one missed day may be acceptable only if flagged, but carrying stale stock across multiple days hides real sellouts.',
                        'Separate feed health from store availability: Report reading coverage (valid store-days / expected store-days) alongside stockout rate on every weekly scorecard.',
                        'Adjust demand averages separately: When estimating true demand for replenishment, exclude confirmed zero-stock days from the average daily sales denominator so empty shelves do not lower next week’s forecast.',
                    ],
                ],
            ],
        ],

        'evaluate-demand-forecasts' => [
            'slug' => 'evaluate-demand-forecasts',
            'title' => 'When is a demand forecast good enough to use?',
            'meta_title' => 'When Is a Demand Forecast Good Enough to Use? | Darsenne',
            'meta_description' => 'How to benchmark a new demand forecast against a simple baseline and link forecast accuracy directly to replenishment decisions.',
            'byline' => 'Darsenne',
            'category' => 'Planning & Forecasting',
            'reading_time' => '6 min read',
            'takeaway' => 'A forecast is only worth deploying if it beats a transparent simple baseline on out-of-sample data—and meaningfully changes reorder quantities, transfer timing, or safety stock.',
            'summary' => 'Teams often spend months building complex forecasting pipelines without testing whether they beat a 4-week moving average or improve real replenishment decisions.',
            'related_service' => ['label' => 'Inventory Planning', 'href' => '/services/inventory-planning'],
            'related_example' => ['label' => 'Footwear replenishment example', 'href' => '/work/footwear-replenishment'],
            'sections' => [
                [
                    'id' => 'compare-against-baseline',
                    'heading' => 'Always test against a simple, honest baseline first',
                    'paragraphs' => [
                        'Before trusting any statistical or machine-learning forecast, benchmark it on historical holdout weeks against a transparent baseline—such as a trailing 4-week moving average (adjusted for stockout days) or a same-period seasonal naive baseline.',
                        'Use Weighted Absolute Percentage Error (WAPE) and forecast bias at the exact decision grain (for example, Store × SKU × Week for transfers, or DC × Style × Month for vendor POs). Evaluating only at national monthly totals makes poor local forecasts look artificially accurate.',
                    ],
                    'table' => [
                        'caption' => 'Illustrative example — comparing a baseline against a candidate forecast (sample data)',
                        'headers' => ['Method (Holdout Weeks 41–48)', 'Store-SKU WAPE', 'Bias (Forecast - Actual)', 'Operational Verdict'],
                        'rows' => [
                            ['Simple 4-Week Moving Average (unadjusted)', '34.2%', '-8.5% (under-forecasts stocked-out stores)', 'Weak on fast movers that stocked out'],
                            ['Stockout-Adjusted 4-Week Baseline', '27.8%', '-1.2%', 'Strong, transparent starting benchmark'],
                            ['Candidate Seasonal + Promo Model', '24.9%', '+0.8%', 'Beats adjusted baseline by 2.9 pts; pilot-worthy'],
                        ],
                    ],
                ],
                [
                    'id' => 'connect-to-decision',
                    'heading' => 'Connect accuracy to a real planning decision',
                    'paragraphs' => [
                        'A 3-point accuracy gain in a slide deck means nothing if carton minimums, supplier lead times, and shelf minimums absorb the difference. Simulate the actual replenishment decision on past weeks:',
                    ],
                    'bullets' => [
                        'Would the improved forecast have triggered a transfer or reorder earlier enough to prevent lost sales?',
                        'How many fewer excess units would have landed in slow-moving stores?',
                        'Does lower bias reduce emergency air freight or reactive inter-store transfers?',
                    ],
                ],
                [
                    'id' => 'when-good-enough',
                    'heading' => 'Practical criteria for going live in a pilot',
                    'paragraphs' => [
                        'A forecast is ready for a supervised planning pilot when it consistently beats your stockout-adjusted baseline on the target category, stays close to zero systematic bias (so it neither starves shelves nor floods warehouses), and exposes clear drivers planners can challenge.',
                        'Even then, pair the forecast with explicit human review thresholds for new launches, clearance markdowns, and exceptional local events where historical sales cannot speak.',
                    ],
                ],
            ],
        ],
    ],
];
