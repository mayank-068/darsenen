<?php
declare(strict_types=1);

return [
    'about' => [
        'meta' => [
            'title' => 'About | Darsenne',
            'description' => 'We build planning tools with the people who use them. Learn how Darsenne consultants, data engineers, and retail planners collaborate.',
        ],
        'eyebrow' => 'About Darsenne',
        'headline' => 'We build planning tools with the people who use them.',
        'supporting' => 'Darsenne is a B2B data and analytics consulting firm dedicated to retailers and consumer goods companies. We focus on the operational middle ground where raw sales and inventory data turns into practical weekly decisions.',
        'image' => [
            'slug' => 'planning-desk',
            'alt' => 'Operations planning desk with laptop showing clean charts and tables beside a notebook.',
            'caption' => 'Working prototypes and weekly decision sheets are co-designed directly with merchandising and operations teams.',
        ],
        'collaboration' => [
            [
                'role' => 'Consultants',
                'focus' => 'Frame the merchandising, replenishment, or distributor reporting decision, define metrics with finance and operations, and lead pilot reviews.',
            ],
            [
                'role' => 'Data Engineers',
                'focus' => 'Connect POS, ERP, warehouse, and distributor extracts, build deterministic SKU/store mappings, and put missing-feed checks in place.',
            ],
            [
                'role' => 'Your Planners & Analysts',
                'focus' => 'Review weekly outputs, test edge cases against store reality, own final transfer or order approvals, and take over documented workflows.',
            ],
        ],
        'principles' => [
            [
                'title' => 'Decision before dashboard',
                'body' => 'Every table, chart, or forecast starts from the weekly or monthly action it supports—never from vanity visuals.',
            ],
            [
                'title' => 'Honest numbers over silent assumptions',
                'body' => 'When a store snapshot or distributor file is late, reports flag it explicitly as provisional instead of hiding gaps in averages.',
            ],
            [
                'title' => 'Human-in-the-loop planning',
                'body' => 'Recommendations explain why a transfer or reorder is proposed so planners stay in control of exceptions, vendor constraints, and brand judgment.',
            ],
            [
                'title' => 'Built to be handed over',
                'body' => 'We document schemas, formulas, and operational runbooks cleanly so your internal team can run the process independently or engage us for support.',
            ],
        ],
    ],

    'how_we_work' => [
        'meta' => [
            'title' => 'How We Work | Darsenne',
            'description' => 'From introductory conversation and a 2–3 week fixed-fee diagnostic to an 8–12 week milestone pilot and clean handover or managed support.',
        ],
        'eyebrow' => 'Engagement Model',
        'headline' => 'Structured in clear stages with explicit decision gates.',
        'supporting' => 'You should not have to commit to a multi-year transformation before knowing whether your source data supports the decision. Our engagements step cleanly from scoping to pilot validation and handover.',
        'stages' => [
            [
                'step' => '01',
                'title' => 'Introductory conversation',
                'duration' => '30–45 minutes',
                'commercial' => 'No fee',
                'summary' => 'Understand where reports disagree, where stockouts or overstocks hurt most, and which systems hold sales and inventory records.',
                'deliverables' => [
                    'Clarify the primary decision (replenishment, distributor reporting, or data reconciliation)',
                    'Confirm whether a focused diagnostic makes sense and outline required sample exports',
                ],
                'decision_point' => 'Decide whether to proceed to a scoped Diagnostic.',
            ],
            [
                'step' => '02',
                'title' => 'Diagnostic',
                'duration' => 'Typically 2–3 weeks',
                'commercial' => 'Fixed-fee',
                'summary' => 'Inspect historical exports, test SKU and location joins, measure missing-feed patterns, and design the target pilot specification.',
                'deliverables' => [
                    'Data quality & gap audit across POS, inventory, orders, and master catalogs',
                    'Agreed metric glossary and reconciliation rules',
                    'Scoped pilot plan with baseline metrics, target stores/SKUs, and milestones',
                ],
                'decision_point' => 'Review findings and approve the Pilot scope, timeline, and fee before any build begins.',
            ],
            [
                'step' => '03',
                'title' => 'Pilot',
                'duration' => 'Typically 8–12 weeks',
                'commercial' => 'Milestone-based',
                'summary' => 'Build the pipeline, weekly scorecard, or replenishment recommendation sheet for a defined subset of stores or channels and measure results against baseline.',
                'deliverables' => [
                    'Automated data ingestion and exception flags for the pilot scope',
                    'Weekly scorecard or planner-ready transfer/reorder sheets in live review',
                    'Mid-pilot calibration and end-of-pilot evaluation comparing outcomes and trade-offs',
                ],
                'decision_point' => 'Confirm pilot performance and choose internal Handover, wider rollout, or Managed Support.',
            ],
            [
                'step' => '04',
                'title' => 'Handover or Managed Support',
                'duration' => 'Ongoing',
                'commercial' => 'Included handover / Monthly support',
                'summary' => 'Transition documented code, SQL models, and operating checklists to your team—or retain Darsenne for ongoing feed monitoring and monthly reviews.',
                'deliverables' => [
                    'Full schema documentation, mapping tables, and team walkthroughs',
                    'Optional monthly Managed Analytics retainer for monitoring, triage, and parameter reviews',
                ],
                'decision_point' => 'Operate independently with your internal team or set an agreed monthly support scope.',
            ],
        ],
        'pricing_note' => 'Commercial structure: Fixed-fee diagnostics, milestone-based pilots, and monthly managed support. Fees follow scope—determined by source count, data complexity, and operational cadence.',
    ],

    'data_handling' => [
        'meta' => [
            'title' => 'Data Handling | Darsenne',
            'description' => 'Practical overview for technical and procurement reviewers covering data scope, approved access, processing environment, ownership, monitoring, and handover.',
        ],
        'eyebrow' => 'Technical & Procurement Overview',
        'headline' => 'Practical data handling built around least-privilege scope.',
        'supporting' => 'We work with commercial sales, inventory, and product operations data—not consumer credit cards or unrelated personal records. Specific tooling, hosting regions, and retention windows are agreed in writing during scoping.',
        'topics' => [
            [
                'title' => 'Data scope & minimization',
                'summary' => 'Engagements ingest only the operational fields required for reporting and replenishment: SKU codes, store/distributor identifiers, transaction dates, unit sales, stock balances, and open orders.',
                'scoping_note' => 'Agreed during scoping: exact column list, exclusion of customer PII (names, phone numbers, addresses), and historical lookback window.',
            ],
            [
                'title' => 'Approved access & tools',
                'summary' => 'Access uses dedicated, revocable read-only exports, SFTP drops, or service credentials approved by your IT or operations lead—never shared personal logins.',
                'scoping_note' => 'Agreed during scoping: transfer method (scheduled export, cloud bucket, or database read replica), approved BI/spreadsheet tools, and credential rotation rules.',
            ],
            [
                'title' => 'Processing environment',
                'summary' => 'Pipelines can run inside your organization’s cloud/warehouse environment or in an isolated project workspace configured specifically for the engagement.',
                'scoping_note' => 'Agreed during scoping: hosting location, regional data-residency preferences, and encryption-in-transit / encryption-at-rest requirements.',
            ],
            [
                'title' => 'Client ownership',
                'summary' => 'Your source data, cleaned analytical tables, business metric definitions, and custom engagement deliverables remain owned by your organization.',
                'scoping_note' => 'Agreed during scoping: intellectual property terms in the Master Services Agreement and reuse boundaries for general engineering utilities.',
            ],
            [
                'title' => 'Monitoring & exception logging',
                'summary' => 'Automated job logs record feed arrival status, row counts, schema mismatches, and control-total variances without dumping raw record contents into diagnostic alerts.',
                'scoping_note' => 'Agreed during scoping: alert recipients, escalation SLA, and log retention period.',
            ],
            [
                'title' => 'Handover & offboarding',
                'summary' => 'At engagement close or transition to your internal team, we hand over schemas, runbooks, and mapping tables, revoke project access credentials, and confirm deletion or return of working copies.',
                'scoping_note' => 'Agreed during scoping: formal offboarding checklist, retention cutoffs, and written deletion confirmation.',
            ],
        ],
    ],

    'careers' => [
        'meta' => [
            'title' => 'Careers | Darsenne',
            'description' => 'Start your career in data and consulting at Darsenne. Explore our Business Operations Intern – Data & Reporting remote internship.',
        ],
        'eyebrow' => 'Careers',
        'headline' => 'Start your career in data and consulting.',
        'supporting' => 'Join a focused consulting practice working directly on retail and consumer goods data, weekly operational reporting, and inventory decisions.',
        'why_darsenne' => [
            [
                'title' => 'Real operational datasets',
                'body' => 'Work on structured sales, store, and inventory reporting tasks rather than generic mock exercises—always under clear template guidance and consultant review.',
            ],
            [
                'title' => 'Structured mentorship',
                'body' => 'Every assignment comes with completed reference examples, clear quality checks, and a weekly remote check-in with your supervising consultant.',
            ],
            [
                'title' => 'Respect for academic schedules',
                'body' => 'Our internship is designed at 15 hours per week with flexibility around university classes and exams.',
            ],
        ],
        'job_copy' => [
            'about_role' => [
                'The Business Operations Intern – Data & Reporting role is an entry-level business analysis position supporting Darsenne’s consulting and reporting workflows.',
                'You will work directly with spreadsheets and presentation decks to keep weekly retail and consumer goods reporting accurate, consistent, and ready for client review. A supervising consultant provides completed examples, templates, and a weekly remote check-in, and reviews all client-facing work before it goes out.',
            ],
            'what_you_will_do' => [
                'Clean raw sales and stock spreadsheets received from retail stores or distributors',
                'Standardize store names, SKU labels, and date formats across weekly exports',
                'Flag missing store submissions, negative balances, or duplicate invoice rows',
                'Reconcile weekly summary totals against source sheets before reporting cutoffs',
                'Refresh recurring charts and update weekly review slide decks using Excel or Google Sheets and PowerPoint or Google Slides',
            ],
            'typical_assignment' => [
                'title' => 'The 12-store weekly sales report',
                'intro' => 'In a typical weekly cycle, you open the shared workbook containing exports from 12 retail stores:',
                'steps' => [
                    'Check which of the 12 stores submitted complete figures for the week and log any missing or late files.',
                    'Reconcile store unit and revenue totals against the summary tab to confirm zero formula or copy-paste variance.',
                    'Update two recurring performance charts in the weekly review slide deck.',
                    'Write a short, plain-English observation noting top movements, missing-feed flags, or anomalies for the supervising consultant.',
                ],
            ],
            'what_you_will_bring' => [
                'Basic spreadsheet familiarity (sorting, filtering, simple sums/averages, and comfort working with structured tables in Excel or Google Sheets)',
                'Clear, concise written communication',
                'Careful attention to detail when checking totals, dates, and labels',
                'Students and recent graduates from any academic discipline are welcome—formal data science coursework is not required',
            ],
            'what_you_will_learn' => [
                'Practical data hygiene, reconciliation habits, and weekly consulting reporting standards',
                'Hands-on training covering our reporting process and pivot tables',
                'How retail sales, stock-on-hand, and store completeness flags inform real merchandising decisions',
                'How to write crisp, decision-oriented observations for senior stakeholders',
            ],
            'how_to_apply' => [
                'workflow' => 'Recruiting documents stay in our email workflow rather than an online upload portal. To apply, email Ananya Rao with your résumé attached and a short introduction explaining your interest and availability.',
                'button_note' => 'Clicking "Apply by email" opens a draft in your default mail client addressed to ananya@darsenne.co.in with the exact subject line prefilled. Sending that email delivers your application. If you use webmail in a browser, copy the address and subject line directly.',
                'process' => [
                    'Résumé review by People Operations and the hiring team',
                    'Short remote interview covering your background, availability, and interest in data and operations',
                    'Brief sample-data exercise if needed',
                ],
                'ownership' => 'People Operations owns application acknowledgment, status updates, and final outcomes.',
            ],
        ],
    ],
];
