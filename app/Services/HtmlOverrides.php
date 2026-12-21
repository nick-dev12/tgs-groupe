<?php

declare(strict_types=1);

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMXPath;

final class HtmlOverrides
{
    public static function apply(string $html, string $page): string
    {
        $entries = DevOverrideStore::forPage($page);
        if ($entries === [] || trim($html) === '') {
            return $html;
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = true;
        $dom->formatOutput = false;

        $previous = libxml_use_internal_errors(true);
        $loaded = $dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded) {
            return $html;
        }

        foreach (iterator_to_array($dom->childNodes) as $node) {
            if ($node->nodeType === XML_PI_NODE) {
                $dom->removeChild($node);
            }
        }

        $changed = false;
        foreach ($entries as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $node = self::findNode($dom, (string) ($entry['domPath'] ?? ''));
            if (!$node instanceof DOMElement) {
                continue;
            }

            $type = (string) ($entry['type'] ?? '');
            $value = (string) ($entry['value'] ?? '');

            if ($type === 'text') {
                while ($node->firstChild) {
                    $node->removeChild($node->firstChild);
                }
                $node->appendChild($dom->createTextNode($value));
                $changed = true;
            } elseif ($type === 'image' && strcasecmp($node->tagName, 'img') === 0) {
                if (preg_match('#^/media/[a-zA-Z0-9._-]+$#', $value) || preg_match('#^assets/#', $value)) {
                    $node->setAttribute('src', self::prefixBase($value));
                    $node->removeAttribute('srcset');
                    $node->removeAttribute('sizes');
                    $node->removeAttribute('loading');
                    $changed = true;
                }
            }
        }

        if (!$changed) {
            return $html;
        }

        return self::restoreUtf8((string) $dom->saveHTML());
    }

    /**
     * saveHTML() convertit tout caractère non-ASCII en entité HTML. On ne
     * redécode que les entités correspondant à des caractères non-ASCII
     * (toujours sûrs en UTF-8) en préservant &amp; &lt; &gt; &quot; etc.
     */
    private static function restoreUtf8(string $html): string
    {
        return (string) preg_replace_callback(
            '/&(?:#[0-9]+|#x[0-9a-fA-F]+|[a-zA-Z][a-zA-Z0-9]*);/',
            static function (array $m): string {
                $decoded = html_entity_decode($m[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if ($decoded !== $m[0] && preg_match('/[^\x00-\x7F]/', $decoded)) {
                    return $decoded;
                }
                return $m[0];
            },
            $html
        );
    }

    private static function prefixBase(string $value): string
    {
        if (str_starts_with($value, '/media/')) {
            return url(ltrim($value, '/'));
        }
        return $value;
    }

    private static function findNode(DOMDocument $dom, string $domPath): ?DOMElement
    {
        if ($domPath === '') {
            return null;
        }

        $segments = array_values(array_filter(explode('/', $domPath)));
        $first = array_shift($segments);
        if ($first !== 'html[1]' || !$dom->documentElement) {
            return null;
        }

        $current = $dom->documentElement;
        foreach ($segments as $segment) {
            if (!preg_match('/^([a-z0-9-]+)\[(\d+)\]$/', $segment, $m)) {
                return null;
            }
            [, $tag, $index] = $m;
            $index = (int) $index;
            $count = 0;
            $found = null;

            foreach ($current->childNodes as $child) {
                if (!$child instanceof DOMElement) {
                    continue;
                }
                if (strcasecmp($child->tagName, $tag) !== 0) {
                    continue;
                }
                $count++;
                if ($count === $index) {
                    $found = $child;
                    break;
                }
            }

            if (!$found) {
                return null;
            }
            $current = $found;
        }

        return $current;
    }
}
