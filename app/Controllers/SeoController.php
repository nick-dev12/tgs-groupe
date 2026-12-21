<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\ContentRepositoryInterface;

final class SeoController
{
    public function __construct(private readonly ContentRepositoryInterface $content)
    {
    }

    public function robots(Request $request): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /api/',
            'Disallow: /developer',
            '',
            'Sitemap: ' . absolute_url('/sitemap.xml'),
            '',
        ]);

        return new Response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemap(Request $request): Response
    {
        $entries = [
            [
                'path' => '/',
                'lastmod' => $this->lastModified([
                    base_path('data/home.php'),
                    base_path('data/site.php'),
                    base_path('resources/views/home'),
                ]),
                'changefreq' => 'weekly',
                'priority' => '1.0',
                'images' => [
                    'img/editorial/dakar-conseil.webp',
                ],
            ],
        ];

        foreach ($this->content->services() as $service) {
            if (!is_array($service)) {
                continue;
            }

            $slug = (string) ($service['slug'] ?? '');
            $template = (string) ($service['template'] ?? '');

            if ($slug === '' || $template === '') {
                continue;
            }

            $images = [];
            $editorialImage = $service['image'][0] ?? null;

            if (is_string($editorialImage) && trim($editorialImage) !== '') {
                $images[] = 'img/editorial/' . ltrim($editorialImage, '/') . '.webp';
            }

            $entries[] = [
                'path' => '/services/' . $slug,
                'lastmod' => $this->lastModified([
                    base_path('data/services.php'),
                    base_path('resources/views/services/' . $template . '.php'),
                ]),
                'changefreq' => 'monthly',
                'priority' => '0.9',
                'images' => $images,
            ];
        }

        return new Response($this->sitemapXml($entries), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private function sitemapXml(array $entries): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        foreach ($entries as $entry) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . $this->xmlEscape(absolute_url($entry['path'])) . "</loc>\n";
            $xml .= '    <lastmod>' . $entry['lastmod'] . "</lastmod>\n";
            $xml .= '    <changefreq>' . $entry['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $entry['priority'] . "</priority>\n";

            foreach (($entry['images'] ?? []) as $image) {
                $xml .= "    <image:image>\n";
                $xml .= '      <image:loc>' . $this->xmlEscape(absolute_asset($image)) . "</image:loc>\n";
                $xml .= "    </image:image>\n";
            }

            $xml .= "  </url>\n";
        }

        return $xml . "</urlset>\n";
    }

    private function lastModified(array $paths): string
    {
        $timestamps = [];

        foreach ($paths as $path) {
            if (is_file($path)) {
                $timestamps[] = (int) filemtime($path);
                continue;
            }

            if (!is_dir($path)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $timestamps[] = (int) $file->getMTime();
                }
            }
        }

        return gmdate('Y-m-d', $timestamps !== [] ? max($timestamps) : time());
    }

    private function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
