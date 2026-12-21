<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Env;

final class DeveloperAuth
{
    private const COOKIE_NAME = 'tgs_dev';
    private const SESSION_TTL = 2592000; // 30 jours
    private const OTP_TTL = 600; // 10 minutes

    public static function masterEmail(): string
    {
        $email = trim((string) Env::get('DEV_MASTER_EMAIL', 'webgeniuses12@gmail.com'));
        return $email !== '' ? strtolower($email) : 'webgeniuses12@gmail.com';
    }

    public static function storageDir(): string
    {
        $dir = base_path('storage/developer');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return $dir;
    }

    public static function isValidEmail(string $email): bool
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 190;
    }

    public static function isAuthorized(string $email): bool
    {
        return in_array(strtolower(trim($email)), self::authorizedEmails(), true);
    }

    public static function authorizedEmails(): array
    {
        $data = self::readJson('authorized.json', ['emails' => []]);
        return array_values(array_filter(array_map(
            static fn ($item): string => strtolower(trim((string) $item)),
            is_array($data['emails'] ?? null) ? $data['emails'] : []
        )));
    }

    public static function authorize(string $email): void
    {
        $email = strtolower(trim($email));
        $emails = self::authorizedEmails();
        if (!in_array($email, $emails, true)) {
            $emails[] = $email;
        }
        self::writeJson('authorized.json', ['emails' => $emails, 'updated_at' => date('c')]);
    }

    public static function createOtp(string $email): string
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otps = self::readJson('otps.json', []);
        $otps[strtolower(trim($email))] = [
            'hash' => hash('sha256', $code),
            'expires' => time() + self::OTP_TTL,
            'attempts' => 0,
            'created' => date('c'),
        ];
        self::writeJson('otps.json', $otps);
        return $code;
    }

    public static function verifyOtp(string $email, string $code): string
    {
        $email = strtolower(trim($email));
        $otps = self::readJson('otps.json', []);
        $entry = $otps[$email] ?? null;

        if (!is_array($entry)) {
            return 'missing';
        }
        if (($entry['expires'] ?? 0) < time()) {
            unset($otps[$email]);
            self::writeJson('otps.json', $otps);
            return 'expired';
        }

        $entry['attempts'] = (int) ($entry['attempts'] ?? 0) + 1;
        if ($entry['attempts'] > 6) {
            unset($otps[$email]);
            self::writeJson('otps.json', $otps);
            return 'locked';
        }

        if (!hash_equals((string) ($entry['hash'] ?? ''), hash('sha256', trim($code)))) {
            $otps[$email] = $entry;
            self::writeJson('otps.json', $otps);
            return 'invalid';
        }

        unset($otps[$email]);
        self::writeJson('otps.json', $otps);
        return 'ok';
    }

    public static function createSession(string $email): array
    {
        $token = bin2hex(random_bytes(32));
        $csrf = bin2hex(random_bytes(32));
        $sessions = self::readJson('sessions.json', []);

        foreach ($sessions as $key => $session) {
            if (($session['expires'] ?? 0) < time()) {
                unset($sessions[$key]);
            }
        }

        $sessions[hash('sha256', $token)] = [
            'email' => strtolower(trim($email)),
            'csrf' => hash('sha256', $csrf),
            'csrf_raw' => $csrf,
            'expires' => time() + self::SESSION_TTL,
            'created' => date('c'),
        ];
        self::writeJson('sessions.json', $sessions);

        return ['token' => $token, 'csrf' => $csrf, 'ttl' => self::SESSION_TTL];
    }

    public static function current(): ?array
    {
        $token = $_COOKIE[self::COOKIE_NAME] ?? '';
        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }

        $sessions = self::readJson('sessions.json', []);
        $session = $sessions[hash('sha256', $token)] ?? null;

        if (!is_array($session) || ($session['expires'] ?? 0) < time()) {
            return null;
        }

        return [
            'email' => (string) ($session['email'] ?? ''),
            'token' => $token,
            'csrf_hash' => (string) ($session['csrf'] ?? ''),
            'csrf' => (string) ($session['csrf_raw'] ?? ''),
        ];
    }

    public static function checkCsrf(array $current, ?string $csrf): bool
    {
        return is_string($csrf)
            && $csrf !== ''
            && hash_equals((string) ($current['csrf_hash'] ?? ''), hash('sha256', $csrf));
    }

    public static function destroySession(): void
    {
        $token = $_COOKIE[self::COOKIE_NAME] ?? '';
        if (is_string($token) && preg_match('/^[a-f0-9]{64}$/', $token)) {
            $sessions = self::readJson('sessions.json', []);
            unset($sessions[hash('sha256', $token)]);
            self::writeJson('sessions.json', $sessions);
        }
    }

    public static function cookieName(): string
    {
        return self::COOKIE_NAME;
    }

    public static function rateLimited(string $key, int $maxAttempts, int $windowSeconds): bool
    {
        $rates = self::readJson('rate.json', []);
        $now = time();
        $entries = array_values(array_filter(
            is_array($rates[$key] ?? null) ? $rates[$key] : [],
            static fn ($ts): bool => is_int($ts) && $ts > $now - $windowSeconds
        ));

        if (count($entries) >= $maxAttempts) {
            $rates[$key] = $entries;
            self::writeJson('rate.json', $rates);
            return true;
        }

        $entries[] = $now;
        $rates[$key] = $entries;
        self::writeJson('rate.json', $rates);
        return false;
    }

    private static function readJson(string $file, array $default): array
    {
        $path = self::storageDir() . DIRECTORY_SEPARATOR . $file;
        if (!is_file($path)) {
            return $default;
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? $decoded : $default;
    }

    private static function writeJson(string $file, array $data): void
    {
        $path = self::storageDir() . DIRECTORY_SEPARATOR . $file;
        $tmp = $path . '.tmp';
        file_put_contents($tmp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
        rename($tmp, $path);
    }
}
