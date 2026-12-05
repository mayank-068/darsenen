<?php
declare(strict_types=1);

return [
    'contact' => [
        'meta' => [
            'title' => 'Contact | Darsenne',
            'description' => 'Discuss a retail or consumer goods data project, explore a partnership, ask a recruiting question, or submit a privacy request.',
        ],
        'eyebrow' => 'Contact',
        'headline' => 'Tell us what you’re trying to improve.',
        'supporting' => 'Choose the route that fits your message. Keep confidential records, customer spreadsheets, and attachments for an approved follow-up channel.',
    ],

    'client_support' => [
        'meta' => [
            'title' => 'Client Support | Darsenne',
            'description' => 'Support instructions for existing Darsenne clients—use your agreed project channel first, or the engagement fallback route when configured.',
        ],
        'eyebrow' => 'Existing Clients',
        'headline' => 'Client Support',
        'supporting' => 'For active engagements, your agreed project channel (shared Slack/Teams channel, project mailbox, or designated consultant contact) is always the fastest route and carries your engagement context.',
        'primary_channel_steps' => [
            'Post feed exceptions, missing store exports, or schema alerts in your agreed project support channel.',
            'Include the affected report name, date or week number, and whether any store or distributor file arrived late.',
            'Follow-up and triage follow the response windows agreed in your engagement’s support schedule.',
        ],
        'confidential_notice' => 'Do not paste sensitive credentials, API keys, or raw customer files into the web form below.',
    ],

    'privacy' => [
        'meta' => [
            'title' => 'Privacy | Darsenne',
            'description' => 'How Darsenne handles website inquiry forms, recruiting emails, essential session cookies, and privacy requests.',
        ],
        'eyebrow' => 'Privacy Notice',
        'headline' => 'Privacy & Website Data',
        'supporting' => 'This notice describes accurately how the Darsenne website collects and processes information when you browse pages, submit an inquiry, or apply for a role by email.',
        'sections' => [
            [
                'heading' => '1. Who operates this website',
                'paragraphs' => [
                    'This website is operated by Darsenne (darsenne.co.in), a B2B data and analytics consulting firm serving retailers and consumer goods companies.',
                ],
            ],
            [
                'heading' => '2. Inquiry & support forms',
                'paragraphs' => [
                    'When you submit a project, partnership, recruiting question, privacy, or fallback client support form on this site, we collect only the fields presented on that form: your name, email address, optional company or project reference, any selected service or industry context, and your message.',
                    'Form submissions are stored in Darsenne’s private inquiry database and routed to the designated internal recipient via authenticated email so the relevant team can respond. Please keep confidential client spreadsheets, attachments, and sensitive operational records for an approved follow-up channel rather than entering them in public web forms.',
                ],
            ],
            [
                'heading' => '3. Internship applications by email',
                'paragraphs' => [
                    'Internship applications are handled through direct email to Ananya Rao (ananya@darsenne.co.in) rather than an online document upload portal. Résumés and introductory messages sent to that address are reviewed by People Operations and the hiring team solely to evaluate and communicate regarding your application.',
                ],
            ],
            [
                'heading' => '4. Cookies, logs, and analytics',
                'paragraphs' => [
                    'This site runs with third-party tracking and advertising scripts disabled by default. We use a strictly necessary first-party session cookie (darsenne_sid) solely to protect forms against Cross-Site Request Forgery (CSRF), prevent duplicate submissions on page reload, and apply basic abuse rate limiting.',
                    'Form inputs and personal data are kept out of page URLs, client-side analytics, and diagnostic error logs.',
                ],
            ],
            [
                'heading' => '5. Retention and your privacy requests',
                'paragraphs' => [
                    'Inquiry records and recruiting emails are retained only as long as operationally necessary to respond, maintain business correspondence, or meet applicable legal obligations. Operational retention schedules are reviewed and enforced by Darsenne’s site owner.',
                    'You can request access, correction, or deletion of personal information you submitted through this website using the Privacy Request route on our Contact page.',
                ],
            ],
        ],
    ],

    'not_found' => [
        'meta' => [
            'title' => 'Page Not Found (404) | Darsenne',
            'description' => 'The requested page could not be found on Darsenne.',
        ],
        'eyebrow' => 'HTTP 404',
        'headline' => 'We couldn’t find that page.',
        'supporting' => 'The link may be outdated or the address may have a typo. Use one of the verified destinations below to continue.',
    ],
];
