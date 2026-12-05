<?php
declare(strict_types=1);

return [
    'index' => [
        'meta' => [
            'title' => 'Services | Darsenne',
            'description' => 'Data engineering, weekly reporting and BI, inventory planning, and managed analytics for retail and consumer goods teams.',
        ],
        'eyebrow' => 'Capabilities',
        'headline' => 'From messy exports to weekly replenishment decisions.',
        'supporting' => 'Every planning recommendation depends on trustworthy definitions upstream. Our services follow the operational sequence teams use to turn disconnected POS, warehouse, and distributor files into decisions planners can review.',
        'sequence' => [
            [
                'step' => '01',
                'title' => 'Connect and reconcile source data',
                'detail' => 'Standardize store IDs, SKU codes, and calendars across POS, ERP, and distributor spreadsheets so totals match.',
                'service_slug' => 'data-engineering',
            ],
            [
                'step' => '02',
                'title' => 'Publish weekly scorecards with completeness flags',
                'detail' => 'Track availability, sell-through, and forecast variance using agreed definitions and explicit warnings when feeds are late.',
                'service_slug' => 'reporting-bi',
            ],
            [
                'step' => '03',
                'title' => 'Generate planner-reviewed transfer & reorder proposals',
                'detail' => 'Combine sales velocity, stock on hand, incoming orders, and lead times into concrete weekly actions.',
                'service_slug' => 'inventory-planning',
            ],
            [
                'step' => '04',
                'title' => 'Monitor feeds and keep models calibrated',
                'detail' => 'Keep pipelines reliable after handover through scheduled checks, triage, and monthly scope reviews.',
                'service_slug' => 'managed-analytics',
            ],
        ],
    ],

    'items' => [
        'data-engineering' => [
            'slug' => 'data-engineering',
            'title' => 'Data Engineering',
            'nav_label' => 'Data Engineering',
            'meta_title' => 'Data Engineering | Darsenne',
            'meta_description' => 'Connect POS sales, inventory snapshots, purchase orders, and product masters with clear ID matching, total reconciliation, and missing-feed alerts.',
            'headline' => 'Connect sales, inventory, orders, and product data.',
            'summary' => 'We build reliable pipelines that match product and store identifiers, reconcile daily totals against source systems, flag late or broken feeds, and establish clear data ownership.',
            'problem' => 'Merchandising, finance, and warehouse teams pull exports on different schedules with mismatched SKU codes, inconsistent store names, and silent feed gaps—forcing analysts to spend Monday mornings repairing spreadsheets instead of planning stock.',
            'inputs' => [
                'Daily or weekly POS sales and return exports by SKU and location',
                'End-of-day stock-on-hand snapshots and warehouse inventory balances',
                'Open purchase orders, in-transit transfers, and supplier lead-time tables',
                'Product catalog and store/distributor master lists (including legacy SKU aliases)',
            ],
            'deliverables' => [
                'Normalized data model with documented SKU, size, and location mapping rules',
                'Automated reconciliation checks comparing ingested totals against source control totals',
                'Missing-feed and duplicate-record flags delivered before weekly planning meetings',
                'Documented refresh schedules, failure alerts, and named internal ownership',
            ],
            'example_title' => 'Illustrative source-to-report reconciliation flow',
            'example_note' => 'Illustrative example (sample data): How raw POS and distributor files pass matching and completeness checks before reaching a weekly report.',
            'example_rows' => [
                ['Source Feed', 'Raw Record Issue', 'Automated Check Applied', 'Report Status'],
                ['Store POS Sales', '412 transactions; ₹1,840 return offset', 'Reconciled against Z-report total (0 variance)', 'Verified'],
                ['Warehouse Stock CSV', 'Legacy SKU code "RUN-BLK-09" used', 'Mapped via alias table to master SKU-4092', 'Verified'],
                ['North Distributor XLS', 'Expected Monday 08:00; file not received', 'Missing-feed flag raised; prior close held', 'Provisional — 1 feed pending'],
            ],
            'related_example' => [
                'label' => 'Distributor sales reporting example',
                'href' => '/work/distributor-sales-reporting',
                'summary' => 'See how inconsistent distributor spreadsheets are mapped, reconciled, and flagged when a feed is late.',
            ],
            'success_measures' => [
                'Zero unflagged variance between source system totals and reporting tables',
                'Time spent manually cleaning weekly files reduced against baseline hours',
                '100% of late, empty, or schema-broken feeds surfaced automatically before planning cutoffs',
            ],
            'cta_label' => 'Discuss a Data Engineering project',
        ],

        'reporting-bi' => [
            'slug' => 'reporting-bi',
            'title' => 'Reporting & BI',
            'nav_label' => 'Reporting & BI',
            'meta_title' => 'Reporting & BI | Darsenne',
            'meta_description' => 'Weekly operational scorecards with locked metric definitions, clear charts, reconciled totals, and explicit data-completeness flags.',
            'headline' => 'Weekly scorecards your teams actually trust.',
            'summary' => 'We design operational reports and weekly review packs with explicit metric definitions, total reconciliation, readable charts, and visible data-completeness indicators.',
            'problem' => 'Teams lose hours debating whose spreadsheet is right because net sales, stock cover, and sell-through are calculated differently across departments—and dashboards rarely warn readers when a store or distributor feed is missing.',
            'inputs' => [
                'Reconciled sales, stock, and shipment tables (from ERP, POS, or our Data Engineering layer)',
                'Agreed business definitions for net revenue, units sold, returns, and weeks of cover',
                'Store grouping, region hierarchy, and distributor channel classifications',
            ],
            'deliverables' => [
                'Metric glossary defining numerator, denominator, exclusions, and missing-data rules',
                'Weekly operational scorecard (web view, spreadsheet extract, or slide-ready pack)',
                'Automated reconciliation strip tying summary KPIs back to accounting or POS totals',
                'Inline data-completeness badge distinguishing complete figures from provisional estimates',
            ],
            'example_title' => 'Illustrative weekly scorecard with completeness flag',
            'example_note' => 'Illustrative example (sample data): Weekly regional view showing explicit feed coverage and provisional status rather than silent undercounting.',
            'example_rows' => [
                ['Region / Channel', 'Units Sold (Wk 48)', 'Closing Stock', 'Weeks of Cover', 'Data Completeness'],
                ['West Stores (14/14)', '1,420', '4,970', '3.5 wks', 'Complete (100%)'],
                ['South Stores (12/12)', '1,180', '3,540', '3.0 wks', 'Complete (100%)'],
                ['North Distributors (4/5)', '890 (Provisional)', '2,110', '2.4 wks', 'Flagged: 1 feed pending'],
            ],
            'related_example' => [
                'label' => 'Distributor sales reporting example',
                'href' => '/work/distributor-sales-reporting',
                'summary' => 'Inspect a worked distributor scorecard that separates verified figures from a late partner file.',
            ],
            'success_measures' => [
                'Single agreed metric definition adopted across merchandising, finance, and operations',
                'Zero silent under-reporting caused by late store or distributor exports',
                'Faster weekly business review preparation with audit-ready reconciliation',
            ],
            'cta_label' => 'Discuss a Reporting & BI project',
        ],

        'inventory-planning' => [
            'slug' => 'inventory-planning',
            'title' => 'Inventory Planning',
            'nav_label' => 'Inventory Planning',
            'meta_title' => 'Inventory Planning | Darsenne',
            'meta_description' => 'Turn sales, stock on hand, open orders, and lead times into planner-reviewed store transfer and reorder recommendations.',
            'headline' => 'Transfer and reorder decisions built for real planners.',
            'summary' => 'We translate store-level demand, current stock, incoming orders, and supplier lead times into practical weekly transfer and replenishment recommendations that human planners review and approve.',
            'problem' => 'Fast-moving sizes and core SKUs stock out in busy stores while slower branches sit on excess inventory—or replenishment teams reorder late because stockout-censored history understated true local demand.',
            'inputs' => [
                'Recent store-SKU-size sales velocity adjusted for zero-stock days',
                'Current store and warehouse stock on hand plus reserved display minimums',
                'Open purchase orders, in-transit transfers, vendor MOQs, and transit lead times',
            ],
            'deliverables' => [
                'Weekly prioritized transfer and reorder recommendation table with rationale per SKU-store',
                'Stockout-aware demand baseline compared honestly against your current planning method',
                'Clear guardrails for minimum reserve stock, carton multiples, and transfer cost thresholds',
                'Pilot evaluation framework tracking availability, inventory levels, and transfer economics',
            ],
            'example_title' => 'What the planner reviews each week',
            'example_note' => 'Illustrative example (sample data): Planners inspect the exact stock, recent demand, lead time, and reserve rule behind every proposed action before approving.',
            'example_rows' => [
                ['SKU / Size', 'Receiving Store', 'Source Store', 'Proposed Move', 'Planner Guardrail Check'],
                ['Classic Runner — UK 8', 'Store A (2 on hand, 7/wk sales)', 'Store B (20 on hand, 4/wk sales)', 'Transfer 5 pairs', 'Approved subject to 2-day transit & 15-pair reserve at Store B'],
                ['Trail Low — UK 9', 'Store C (3 on hand, 6/wk sales)', 'Central Warehouse (42 on hand)', 'Replenish 6 pairs', 'Within weekly van milk-run; avoids separate parcel cost'],
            ],
            'related_example' => [
                'label' => 'Footwear replenishment example',
                'href' => '/work/footwear-replenishment',
                'summary' => 'Walk through Store A vs. Store B pair counts, reserve stock constraints, and pilot measurement.',
            ],
            'success_measures' => [
                'Core-size in-stock availability in pilot stores compared with control stores or prior baseline',
                'Total inventory days of cover and aging balance across participating locations',
                'Net margin contribution after accounting for inter-store transfer freight and handling',
            ],
            'cta_label' => 'Discuss an Inventory Planning project',
        ],

        'managed-analytics' => [
            'slug' => 'managed-analytics',
            'title' => 'Managed Analytics',
            'nav_label' => 'Managed Analytics',
            'meta_title' => 'Managed Analytics | Darsenne',
            'meta_description' => 'Ongoing feed monitoring, escalation paths, issue resolution, and monthly operational reviews scoped to your engagement.',
            'headline' => 'Keep data feeds and planning sheets dependable every week.',
            'summary' => 'For teams that prefer ongoing stewardship over building an internal data engineering function immediately, we monitor scheduled runs, resolve file exceptions, and hold monthly operational reviews.',
            'problem' => 'Even well-built reporting and replenishment workflows break when a POS vendor changes a column header, a new store opens without a code mapping, or a distributor submits a corrupted file on Monday morning.',
            'inputs' => [
                'Existing Darsenne-built or client-owned pipelines, scorecards, and planning tables',
                'Named client operational contacts for file exceptions and business rule changes',
                'Agreed support hours, escalation tiers, and response targets documented at handover',
            ],
            'deliverables' => [
                'Scheduled pipeline health checks before weekly merchandising and planning meetings',
                'Clear escalation workflow when source exports fail, stall, or change format',
                'Root-cause issue resolution and mapping updates for new SKUs, stores, or distributors',
                'Monthly review summarizing feed reliability, forecast bias, and recommended adjustments',
            ],
            'example_title' => 'Illustrative support & escalation matrix',
            'example_note' => 'Illustrative example: Typical operational cadence agreed during scoping; actual response windows follow the engagement contract.',
            'example_rows' => [
                ['Event Type', 'Detection', 'Initial Action', 'Monthly Review Output'],
                ['Missing store or distributor feed', 'Automated pre-cutoff check', 'Flag scorecard as provisional & notify designated contact', 'Track repeat late-feed sources'],
                ['Unmapped new SKU code', 'Alias lookup validation', 'Hold in exception log & request master update', 'Update catalog mapping rule'],
                ['Seasonal forecast drift', 'Monthly baseline vs. actual WAPE', 'Recalibrate parameters with planning lead', 'Document parameter revision'],
            ],
            'related_example' => [
                'label' => 'How We Work — Handover & Support',
                'href' => '/how-we-work',
                'summary' => 'Review how fixed-fee diagnostics, milestone pilots, and monthly managed support are structured.',
            ],
            'success_measures' => [
                'On-time availability of weekly scorecards and replenishment sheets before planning meetings',
                'Time to detect and resolve broken file schemas or missing mappings',
                'Sustained forecast and inventory metrics tracked consistently across monthly reviews',
            ],
            'cta_label' => 'Discuss Managed Analytics support',
        ],
    ],
];
