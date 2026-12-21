<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\SiteSettings;

final class Seo
{
    public function homeGraph(SiteSettings $site, array $home): array
    {
        $seo = $home['seo'] ?? [];
        $canonical = absolute_url($seo['canonical'] ?? '/');
        $webPage = $this->webPageNode($site, $seo, $canonical);
        $faqItems = $home['faq']['items'] ?? [];

        if (is_array($faqItems) && $faqItems !== []) {
            $webPage['@type'] = ['WebPage', 'FAQPage'];
            $webPage['mainEntity'] = $this->faqEntities($faqItems, $canonical);
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $this->organizationNode($site),
                $this->websiteNode($site),
                $webPage,
            ],
        ];
    }

    public function serviceGraph(SiteSettings $site, array $service): array
    {
        $seo = $service['seo'] ?? [];
        $slug = (string) ($service['slug'] ?? '');
        $canonical = absolute_url($seo['canonical'] ?? '/services/' . $slug);
        $serviceNode = $this->serviceNode($site, $service, $canonical);
        $breadcrumbNode = $this->breadcrumbNode($site, $service, $canonical);
        $webPage = $this->webPageNode($site, $seo, $canonical);
        $webPage['mainEntity'] = ['@id' => $serviceNode['@id']];
        $webPage['breadcrumb'] = ['@id' => $breadcrumbNode['@id']];

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $this->organizationNode($site),
                $this->websiteNode($site),
                $webPage,
                $serviceNode,
                $breadcrumbNode,
            ],
        ];
    }

    private function organizationNode(SiteSettings $site): array
    {
        $brand = $site->brand();
        $contact = $site->contact();
        $socials = $site->socials();
        $name = $brand['name'] ?? 'Taysir Group Services';
        $address = (string) ($contact['address'] ?? '');
        $streetAddress = trim((string) preg_replace('/,\s*Dakar,\s*Sénégal$/u', '', $address));
        $sameAs = [];

        foreach ($socials as $social) {
            $url = $social['url'] ?? null;
            if (is_string($url) && preg_match('#^https?://#i', $url)) {
                $sameAs[] = $url;
            }
        }

        return array_filter([
            '@type' => 'ProfessionalService',
            '@id' => absolute_url('/#organization'),
            'name' => $name,
            'alternateName' => $brand['short_name'] ?? 'TAYSIR',
            'url' => absolute_url('/'),
            'description' => 'Écosystème de services basé à Dakar : développement web et ERP, formation, production visuelle, orientation voyage et commerce en ligne.',
            'logo' => [
                '@type' => 'ImageObject',
                '@id' => absolute_url('/#logo'),
                'url' => absolute_asset('img/taysir-logo.png'),
                'contentUrl' => absolute_asset('img/taysir-logo.png'),
                'caption' => $name,
                'width' => 200,
                'height' => 96,
            ],
            'image' => absolute_asset('img/og/home.jpg'),
            'email' => $contact['email'] ?? null,
            'telephone' => $this->normalizePhone($contact['phone'] ?? null),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $streetAddress !== '' ? $streetAddress : $address,
                'addressLocality' => 'Dakar',
                'addressRegion' => 'Dakar',
                'addressCountry' => 'SN',
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '09:00',
                    'closes' => '18:00',
                ],
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => 'Saturday',
                    'opens' => '09:00',
                    'closes' => '14:00',
                ],
            ],
            'contactPoint' => array_values(array_filter([
                $this->contactPoint($contact['phone'] ?? null, $contact['email'] ?? null),
                $this->contactPoint($contact['phone_secondary'] ?? null, $contact['email'] ?? null),
            ])),
            'areaServed' => [
                [
                    '@type' => 'Country',
                    'name' => 'Sénégal',
                ],
                [
                    '@type' => 'Place',
                    'name' => 'Afrique de l’Ouest',
                ],
            ],
            'sameAs' => $sameAs,
        ], static fn (mixed $value): bool => $value !== null && $value !== [] && $value !== '');
    }

    private function websiteNode(SiteSettings $site): array
    {
        $brand = $site->brand();

        return [
            '@type' => 'WebSite',
            '@id' => absolute_url('/#website'),
            'url' => absolute_url('/'),
            'name' => $brand['name'] ?? 'Taysir Group Services',
            'alternateName' => $brand['short_name'] ?? 'TAYSIR',
            'inLanguage' => 'fr-FR',
            'publisher' => ['@id' => absolute_url('/#organization')],
            'about' => ['@id' => absolute_url('/#organization')],
        ];
    }

    private function webPageNode(SiteSettings $site, array $seo, string $canonical): array
    {
        $brand = $site->brand();
        $image = $seo['image'] ?? 'img/og/home.jpg';

        return [
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => $seo['title'] ?? $brand['name'] ?? 'Taysir Group Services',
            'description' => $seo['description'] ?? 'Taysir Group Services accompagne les projets digitaux, formation, image, mobilité et commerce depuis Dakar.',
            'inLanguage' => 'fr-FR',
            'isPartOf' => ['@id' => absolute_url('/#website')],
            'about' => ['@id' => absolute_url('/#organization')],
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url' => absolute_asset((string) $image),
                'width' => 1200,
                'height' => 630,
            ],
        ];
    }

    private function serviceNode(SiteSettings $site, array $service, string $canonical): array
    {
        $seo = $service['seo'] ?? [];
        $capabilities = $service['capabilities'] ?? [];
        $offers = [];

        foreach ($capabilities as $capability) {
            $title = trim((string) ($capability['title'] ?? ''));
            $description = trim((string) ($capability['description'] ?? ''));

            if ($title === '') {
                continue;
            }

            $offers[] = [
                '@type' => 'Offer',
                'name' => $title,
                'itemOffered' => array_filter([
                    '@type' => 'Service',
                    'name' => $title,
                    'description' => $description !== '' ? $description : null,
                    'provider' => ['@id' => absolute_url('/#organization')],
                ], static fn (mixed $value): bool => $value !== null),
            ];
        }

        $externalUrl = trim((string) ($service['external_url'] ?? ''));

        return array_filter([
            '@type' => 'Service',
            '@id' => $canonical . '#service',
            'name' => $service['name'] ?? 'Service Taysir',
            'serviceType' => $service['eyebrow'] ?? null,
            'description' => $seo['description'] ?? $service['lead'] ?? null,
            'url' => $canonical,
            'sameAs' => $externalUrl !== '' ? $externalUrl : null,
            'image' => absolute_asset((string) ($seo['image'] ?? 'img/og/home.jpg')),
            'provider' => ['@id' => absolute_url('/#organization')],
            'areaServed' => [
                [
                    '@type' => 'Country',
                    'name' => 'Sénégal',
                ],
                [
                    '@type' => 'Place',
                    'name' => 'Afrique de l’Ouest',
                ],
            ],
            'audience' => [
                '@type' => 'Audience',
                'audienceType' => 'Entreprises, professionnels et particuliers',
            ],
            'hasOfferCatalog' => $offers !== [] ? [
                '@type' => 'OfferCatalog',
                '@id' => $canonical . '#prestations',
                'name' => 'Prestations ' . ($service['name'] ?? 'Taysir'),
                'itemListElement' => $offers,
            ] : null,
        ], static fn (mixed $value): bool => $value !== null && $value !== [] && $value !== '');
    }

    private function breadcrumbNode(SiteSettings $site, array $service, string $canonical): array
    {
        return [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Accueil',
                    'item' => absolute_url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $service['name'] ?? 'Service Taysir',
                    'item' => $canonical,
                ],
            ],
        ];
    }

    private function faqEntities(array $items, string $canonical): array
    {
        $entities = [];

        foreach ($items as $index => $item) {
            $question = trim((string) ($item['question'] ?? ''));
            $answer = trim(strip_tags((string) ($item['answer'] ?? '')));

            if ($question === '' || $answer === '') {
                continue;
            }

            $entities[] = [
                '@type' => 'Question',
                '@id' => $canonical . '#faq-question-' . ($index + 1),
                'name' => $question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $answer,
                ],
            ];
        }

        return $entities;
    }

    private function contactPoint(mixed $phone, mixed $email): ?array
    {
        $phone = $this->normalizePhone($phone);
        $email = is_string($email) && trim($email) !== '' ? trim($email) : null;

        if ($phone === null && $email === null) {
            return null;
        }

        return array_filter([
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'telephone' => $phone,
            'email' => $email,
            'availableLanguage' => ['French'],
            'areaServed' => 'SN',
        ], static fn (mixed $value): bool => $value !== null);
    }

    private function normalizePhone(mixed $phone): ?string
    {
        if (!is_string($phone) || trim($phone) === '') {
            return null;
        }

        return preg_replace('/[^+0-9]/', '', trim($phone)) ?: null;
    }
}
