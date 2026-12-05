<?php
declare(strict_types=1);

namespace Darsenne;

final class Seo
{
    public static function buildMeta(array $pageMeta, array $siteConfig, array $appConfig, string $currentPath): array
    {
        $origin = rtrim((string) ($appConfig['canonical_origin'] ?? $siteConfig['brand']['canonical_origin'] ?? 'https://darsenne.co.in'), '/');
        $cleanPath = $currentPath === '/' ? '/' : '/' . trim($currentPath, '/');
        $canonical = $origin . $cleanPath;

        $title = (string) ($pageMeta['title'] ?? 'Darsenne');
        $description = (string) ($pageMeta['description'] ?? $siteConfig['brand']['description']);
        $ogType = (string) ($pageMeta['og_type'] ?? 'website');
        $ogImagePath = (string) ($pageMeta['og_image'] ?? $siteConfig['brand']['og_image'] ?? '/assets/images/og-default.jpg');
        $ogImage = str_starts_with($ogImagePath, 'http') ? $ogImagePath : $origin . '/' . ltrim($ogImagePath, '/');
        $ogImageAlt = (string) ($pageMeta['og_image_alt'] ?? 'Darsenne retail and consumer goods data analytics consulting');

        $env = (string) ($appConfig['env'] ?? 'production');
        $noindex = ($env !== 'production') || !empty($pageMeta['noindex']);

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'og_type' => $ogType,
            'og_image' => $ogImage,
            'og_image_alt' => $ogImageAlt,
            'robots' => $noindex ? 'noindex, nofollow' : 'index, follow',
            'noindex' => $noindex,
            'schemas' => $pageMeta['schemas'] ?? [],
        ];
    }

    public static function organizationSchema(string $origin, string $description): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Darsenne',
            'url' => rtrim($origin, '/'),
            'description' => $description,
        ];
    }

    public static function breadcrumbSchema(string $origin, array $breadcrumbs): array
    {
        $origin = rtrim($origin, '/');
        $items = [];
        $pos = 1;
        foreach ($breadcrumbs as $crumb) {
            $href = (string) ($crumb['href'] ?? '/');
            $items[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => (string) $crumb['label'],
                'item' => $origin . ($href === '/' ? '/' : '/' . trim($href, '/')),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    public static function articleSchema(string $origin, array $article): array
    {
        $origin = rtrim($origin, '/');
        $url = $origin . '/insights/' . $article['slug'];

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article['title'],
            'description' => $article['summary'],
            'author' => [
                '@type' => 'Organization',
                'name' => 'Darsenne',
                'url' => $origin,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Darsenne',
                'url' => $origin,
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
        ];
    }

    /**
     * JobPosting schema for verified internship facts only.
     * Deliberately omits totalJobOpenings / vacancy counts.
     */
    public static function jobPostingSchema(string $origin, array $role): array
    {
        $origin = rtrim($origin, '/');
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'title' => $role['title'],
            'description' => $role['summary'] . ' Schedule: ' . $role['schedule'] . '. Duration: ' . $role['duration'] . '.',
            'employmentType' => 'INTERN',
            'jobLocationType' => 'TELECOMMUTE',
            'workHours' => '15 hours per week',
            'hiringOrganization' => [
                '@type' => 'Organization',
                'name' => 'Darsenne',
                'sameAs' => $origin,
            ],
            'baseSalary' => [
                '@type' => 'MonetaryAmount',
                'currency' => $role['stipend_currency'],
                'value' => [
                    '@type' => 'QuantitativeValue',
                    'value' => $role['stipend_value'],
                    'unitText' => 'MONTH',
                ],
            ],
            'url' => $origin . '/careers/' . $role['slug'],
        ];

        if (!empty($role['geography'])) {
            $schema['applicantLocationRequirements'] = [
                '@type' => 'Country',
                'name' => (string) $role['geography'],
            ];
        }

        if (!empty($role['application_deadline'])) {
            $schema['validThrough'] = (string) $role['application_deadline'];
        }

        return $schema;
    }
}
