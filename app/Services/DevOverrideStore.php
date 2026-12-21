<?php

declare(strict_types=1);

namespace App\Services;

final class DevOverrideStore
{
    private static function path(): string
    {
        $dir = base_path('storage/overrides');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return $dir . DIRECTORY_SEPARATOR . 'overrides.json';
    }

    public static function all(): array
    {
        $file = self::path();
        if (!is_file($file)) {
            return [];
        }
        $decoded = json_decode((string) file_get_contents($file), true);
        return is_array($decoded) ? $decoded : [];
    }

    public static function forPage(string $page): array
    {
        try {
            $page = self::normalizePage($page);
        } catch (\InvalidArgumentException) {
            return [];
        }

        $all = self::all();
        $entries = $all[$page] ?? [];
        return is_array($entries) ? $entries : [];
    }

    public static function save(string $page, string $domPath, string $type, string $value): array
    {
        $page = self::normalizePage($page);
        self::assertValidDomPath($domPath);
        if (!in_array($type, ['text', 'image'], true)) {
            throw new \InvalidArgumentException('Type de remplacement invalide.');
        }

        $all = self::all();
        $entries = is_array($all[$page] ?? null) ? $all[$page] : [];

        $entries = array_values(array_filter(
            $entries,
            static fn ($entry): bool => !is_array($entry) || ($entry['domPath'] ?? '') !== $domPath
        ));

        $entries[] = [
            'domPath' => $domPath,
            'type' => $type,
            'value' => $value,
            'updated' => date('c'),
        ];
        $all[$page] = $entries;
        self::write($all);

        return end($entries);
    }

    public static function remove(string $page, string $domPath): bool
    {
        $page = self::normalizePage($page);
        $all = self::all();
        $entries = is_array($all[$page] ?? null) ? $all[$page] : [];
        $filtered = array_values(array_filter(
            $entries,
            static fn ($entry): bool => !is_array($entry) || ($entry['domPath'] ?? '') !== $domPath
        ));

        if (count($filtered) === count($entries)) {
            return false;
        }

        if ($filtered === []) {
            unset($all[$page]);
        } else {
            $all[$page] = $filtered;
        }
        self::write($all);
        return true;
    }

    public static function normalizePage(string $page): string
    {
        $page = '/' . ltrim(trim($page), '/');
        $page = $page === '/' ? '/' : rtrim($page, '/');
        if (!preg_match('#^/[a-zA-Z0-9/_-]{0,180}$#', $page)) {
            throw new \InvalidArgumentException('Chemin de page invalide.');
        }
        return $page;
    }

    public static function assertValidDomPath(string $domPath): void
    {
        if (!preg_match('#^html\[1\](/[a-z0-9-]+\[\d+\])+$#', $domPath)) {
            throw new \InvalidArgumentException('Chemin DOM invalide.');
        }
        if (strlen($domPath) > 1200) {
            throw new \InvalidArgumentException('Chemin DOM trop long.');
        }
    }

    private static function write(array $all): void
    {
        $file = self::path();
        $tmp = $file . '.tmp';
        file_put_contents($tmp, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        rename($tmp, $file);
    }
}
