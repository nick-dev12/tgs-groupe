<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Env;
use RuntimeException;

final class SmtpMailer
{
    public static function send(string $to, string $subject, string $textBody): void
    {
        $host = trim((string) Env::get('SMTP_HOST', ''));

        if ($host === '') {
            self::logOnly($to, $subject, $textBody);
            return;
        }

        $port = (int) Env::get('SMTP_PORT', 587);
        $user = (string) Env::get('SMTP_USER', '');
        $pass = (string) Env::get('SMTP_PASS', '');
        $from = trim((string) Env::get('SMTP_FROM', $user));
        $fromName = trim((string) Env::get('SMTP_FROM_NAME', 'Taysir Group Services'));
        $secure = strtolower(trim((string) Env::get('SMTP_SECURE', 'tls')));
        $verifyTls = Env::bool('SMTP_VERIFY_TLS', true);

        if ($from === '') {
            throw new RuntimeException('SMTP_FROM non configuré.');
        }

        $transport = $secure === 'ssl' ? 'ssl' : 'tcp';
        $contextOptions = [];
        if (!$verifyTls) {
            $contextOptions['ssl'] = [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ];
        }
        $context = stream_context_create($contextOptions);

        $socket = @stream_socket_client(
            $transport . '://' . $host . ':' . $port,
            $errno,
            $errstr,
            12,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (!$socket) {
            throw new RuntimeException('Connexion SMTP impossible : ' . $errstr);
        }

        stream_set_timeout($socket, 12);

        try {
            self::expect($socket, [220]);
            self::command($socket, 'EHLO ' . self::heloName(), [250]);

            if ($secure === 'tls') {
                self::command($socket, 'STARTTLS', [220]);
                $crypto = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
                if (!@stream_socket_enable_crypto($socket, true, $crypto)) {
                    throw new RuntimeException('Négociation TLS SMTP impossible.');
                }
                self::command($socket, 'EHLO ' . self::heloName(), [250]);
            }

            if ($user !== '') {
                self::command($socket, 'AUTH LOGIN', [334]);
                self::command($socket, base64_encode($user), [334]);
                self::command($socket, base64_encode($pass), [235]);
            }

            self::command($socket, 'MAIL FROM:<' . $from . '>', [250]);
            self::command($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
            self::command($socket, 'DATA', [354]);

            $headers = [
                'From: ' . self::encodeHeaderName($fromName) . ' <' . $from . '>',
                'To: <' . $to . '>',
                'Subject: ' . self::encodeHeaderName($subject),
                'Date: ' . date(DATE_RFC2822),
                'Message-ID: <' . bin2hex(random_bytes(12)) . '.' . time() . '@' . self::heloName() . '>',
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: 8bit',
            ];

            $message = implode("\r\n", $headers) . "\r\n\r\n" . self::normalizeBody($textBody);
            $message = preg_replace('/\r\n\./', "\r\n..", $message);

            self::command($socket, $message . "\r\n.", [250], true);
            self::command($socket, 'QUIT', [221]);
        } finally {
            fclose($socket);
        }
    }

    private static function heloName(): string
    {
        $host = parse_url((string) Env::get('APP_URL', 'localhost'), PHP_URL_HOST);
        return is_string($host) && $host !== '' ? $host : 'localhost';
    }

    private static function normalizeBody(string $body): string
    {
        return str_replace(["\r\n", "\r", "\n"], "\r\n", $body);
    }

    private static function encodeHeaderName(string $value): string
    {
        if (preg_match('/^[\x20-\x7E]+$/', $value)) {
            return $value;
        }
        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }

    private static function command($socket, string $command, array $expected, bool $raw = false): string
    {
        fwrite($socket, $command . "\r\n");
        return self::expect($socket, $expected);
    }

    private static function expect($socket, array $expected): string
    {
        $response = '';
        while (($line = fgets($socket, 515)) !== false) {
            $response .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }

        $code = (int) substr($response, 0, 3);
        if (!in_array($code, $expected, true)) {
            throw new RuntimeException('Réponse SMTP inattendue : ' . trim($response));
        }

        return $response;
    }

    private static function logOnly(string $to, string $subject, string $body): void
    {
        $dir = base_path('storage/logs');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $entry = '[' . date('c') . "] MAIL SIMULÉ (SMTP_HOST absent)\nÀ : {$to}\nSujet : {$subject}\n{$body}\n---\n";
        file_put_contents($dir . '/mail.log', $entry, FILE_APPEND | LOCK_EX);
    }
}
