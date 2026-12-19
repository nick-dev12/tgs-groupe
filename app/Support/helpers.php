<?php

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($path, '/\\'));
        return BASE_PATH . ($path !== '' ? DIRECTORY_SEPARATOR . $path : '');
    }
}

if (!function_exists('app_base_path')) {
    function app_base_path(): string
    {
        static $basePath = null;

        if ($basePath !== null) {
            return $basePath;
        }

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $directory = str_replace('\\', '/', dirname($scriptName));

        if ($directory === '.' || $directory === '\\') {
            $directory = '';
        }

        if (str_ends_with($directory, '/public')) {
            $directory = substr($directory, 0, -7);
        }

        $basePath = rtrim($directory, '/');
        return $basePath === '/' ? '' : $basePath;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        if ($path === '') {
            $path = '/';
        }

        if (str_starts_with($path, '#') || preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return app_base_path() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('versioned_asset')) {
    function versioned_asset(string $path): string
    {
        $path = ltrim($path, '/');
        $url = asset($path);
        $file = base_path('public/assets/' . $path);

        if (is_file($file)) {
            $url .= '?v=' . substr((string) sha1_file($file), 0, 12);
        }

        return $url;
    }
}


if (!function_exists('app_url')) {
    function app_url(): string
    {
        $configured = \App\Core\Env::get('APP_URL', '');
        $configured = is_string($configured) ? trim($configured) : '';

        if ($configured === '') {
            $configured = 'https://tgs-senegal.com';
        }

        return rtrim($configured, '/');
    }
}

if (!function_exists('absolute_url')) {
    function absolute_url(string $path = ''): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        if ($path === '') {
            $path = '/';
        }

        return app_url() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('absolute_asset')) {
    function absolute_asset(string $path): string
    {
        return absolute_url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
