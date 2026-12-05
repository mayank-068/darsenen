<?php
declare(strict_types=1);

/**
 * Single source of truth for Darsenne recruiting and open roles.
 *
 * To close applications for the internship:
 *   Set 'is_open' => false inside 'roles'['business-operations-intern'].
 *   The role URL stays live with an "Applications closed" state, the email CTA
 *   is removed, and /careers updates automatically.
 *
 * Never add vacancy counts here or on rendered pages.
 */
return [
    'hiring_contact' => [
        'name' => 'Ananya Rao',
        'email' => 'ananya@darsenne.co.in',
        'team' => 'People Operations',
    ],

    'roles' => [
        'business-operations-intern' => [
            'slug' => 'business-operations-intern',
            'is_open' => true,
            'title' => 'Business Operations Intern – Data & Reporting',
            'department' => 'Business Operations & Analytics',
            'location' => 'Remote',
            'employment_type' => 'Internship',
            'duration' => '6 months',
            'schedule' => 'Part-time, 15 hours per week, with flexibility around classes and exams',
            'stipend' => '₹10,000 per month',
            'stipend_currency' => 'INR',
            'stipend_value' => 10000,
            'mailto_subject' => 'Application for Business Operations Intern – Data & Reporting',
            // Optional configurable fields: remain null/empty until explicitly supplied.
            // Only rendered publicly when set to a non-empty string.
            'geography' => null,
            'timezone' => null,
            'application_deadline' => null,
            'summary' => 'Entry-level business analysis internship supporting weekly sales and inventory reporting using spreadsheets, slide decks, and structured data checks.',
            'closed_note' => 'Thank you for your interest in Darsenne. Applications for this internship cycle are currently closed. Check the Careers page for future openings.',
        ],
    ],
];
