<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Services\DevOverrideStore;
use App\Services\DeveloperAuth;
use App\Services\SmtpMailer;
use Throwable;

final class DeveloperController
{
    public function login(Request $request): Response
    {
        $view = new View();

        $html = $view->render('developer/login', [
            'devSession' => DeveloperAuth::current(),
        ], null);

        return Response::html($html);
    }

    public function requestAccess(Request $request): Response
    {
        $email = strtolower(trim((string) $request->input('email', '')));
        if (!DeveloperAuth::isValidEmail($email)) {
            return Response::json(['ok' => false, 'error' => 'invalid_email', 'message' => 'Adresse e-mail invalide.'], 422);
        }

        $ip = $this->clientIp();
        if (DeveloperAuth::rateLimited('req:' . $ip, 10, 3600) || DeveloperAuth::rateLimited('reqmail:' . $email, 5, 3600)) {
            return Response::json(['ok' => false, 'error' => 'rate_limited', 'message' => 'Trop de tentatives. Réessayez plus tard.'], 429);
        }

        if (DeveloperAuth::isAuthorized($email)) {
            return $this->establishSession($email, 'authorized');
        }

        $code = DeveloperAuth::createOtp($email);
        $body = "Une demande d'accès au mode développeur du site Taysir Group Services a été effectuée.\n\n"
            . "Adresse demandée : {$email}\n"
            . "Code de confirmation : {$code}\n\n"
            . "Ce code expire dans 10 minutes. Si vous n'êtes pas à l'origine de cette demande, ignorez ce message.";

        try {
            SmtpMailer::send(DeveloperAuth::masterEmail(), 'Code de confirmation — Mode développeur TGS', $body);
        } catch (Throwable $exception) {
            $this->log('Échec envoi OTP : ' . $exception->getMessage());
            return Response::json([
                'ok' => false,
                'error' => 'mail_failed',
                'message' => "L'envoi du code a échoué. Vérifiez la configuration SMTP.",
            ], 502);
        }

        return Response::json([
            'ok' => true,
            'status' => 'code_sent',
            'message' => 'Un code de confirmation a été envoyé à l’adresse principale de validation.',
        ]);
    }

    public function verifyCode(Request $request): Response
    {
        $email = strtolower(trim((string) $request->input('email', '')));
        $code = trim((string) $request->input('code', ''));

        if (!DeveloperAuth::isValidEmail($email) || !preg_match('/^\d{6}$/', $code)) {
            return Response::json(['ok' => false, 'error' => 'invalid_input', 'message' => 'E-mail ou code invalide.'], 422);
        }

        $ip = $this->clientIp();
        if (DeveloperAuth::rateLimited('ver:' . $ip, 20, 3600)) {
            return Response::json(['ok' => false, 'error' => 'rate_limited', 'message' => 'Trop de tentatives. Réessayez plus tard.'], 429);
        }

        $result = DeveloperAuth::verifyOtp($email, $code);
        if ($result !== 'ok') {
            $messages = [
                'missing' => 'Aucun code actif pour cette adresse. Demandez un nouveau code.',
                'expired' => 'Le code a expiré. Demandez un nouveau code.',
                'locked' => 'Trop de tentatives sur ce code. Demandez un nouveau code.',
                'invalid' => 'Code incorrect.',
            ];
            return Response::json(['ok' => false, 'error' => $result, 'message' => $messages[$result] ?? 'Code incorrect.'], 422);
        }

        DeveloperAuth::authorize($email);
        return $this->establishSession($email, 'activated');
    }

    public function logout(Request $request): Response
    {
        DeveloperAuth::destroySession();
        $this->clearCookie();
        return Response::json(['ok' => true]);
    }

    public function saveOverride(Request $request): Response
    {
        $auth = $this->requireAuth($request);
        if ($auth instanceof Response) {
            return $auth;
        }

        $page = (string) $request->input('page', '');
        $domPath = (string) $request->input('domPath', '');
        $type = (string) $request->input('type', '');
        $value = (string) $request->input('value', '');

        try {
            if ($type === 'text') {
                $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');
                if ($value === '' || strlen($value) > 2000) {
                    return Response::json(['ok' => false, 'message' => 'Texte vide ou trop long (2000 caractères max).'], 422);
                }
            } elseif ($type === 'image') {
                if (!preg_match('#^/media/[a-zA-Z0-9._-]+$#', $value)) {
                    return Response::json(['ok' => false, 'message' => 'Image invalide.'], 422);
                }
            } else {
                return Response::json(['ok' => false, 'message' => 'Type invalide.'], 422);
            }

            $entry = DevOverrideStore::save($page, $domPath, $type, $value);
        } catch (Throwable $exception) {
            return Response::json(['ok' => false, 'message' => $exception->getMessage()], 422);
        }

        return Response::json(['ok' => true, 'entry' => $entry]);
    }

    public function resetOverride(Request $request): Response
    {
        $auth = $this->requireAuth($request);
        if ($auth instanceof Response) {
            return $auth;
        }

        try {
            $removed = DevOverrideStore::remove(
                (string) $request->input('page', ''),
                (string) $request->input('domPath', '')
            );
        } catch (Throwable $exception) {
            return Response::json(['ok' => false, 'message' => $exception->getMessage()], 422);
        }

        return Response::json(['ok' => true, 'removed' => $removed]);
    }

    public function uploadImage(Request $request): Response
    {
        $auth = $this->requireAuth($request);
        if ($auth instanceof Response) {
            return $auth;
        }

        $file = $_FILES['image'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return Response::json(['ok' => false, 'message' => 'Aucun fichier valide reçu.'], 422);
        }

        if (($file['size'] ?? 0) > 4 * 1024 * 1024) {
            return Response::json(['ok' => false, 'message' => 'Image trop lourde (4 Mo max).'], 422);
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        if (!is_file($tmp)) {
            return Response::json(['ok' => false, 'message' => 'Fichier temporaire introuvable.'], 422);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? (string) finfo_file($finfo, $tmp) : '';
        if ($finfo) {
            finfo_close($finfo);
        }

        $map = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];

        if (!isset($map[$mime])) {
            return Response::json(['ok' => false, 'message' => 'Format non pris en charge (jpg, png, webp, gif).'], 422);
        }

        $content = file_get_contents($tmp);
        if ($content === false || strlen($content) < 32) {
            return Response::json(['ok' => false, 'message' => 'Fichier illisible.'], 422);
        }

        $name = 'img_' . substr(hash('sha256', $content), 0, 24) . '.' . $map[$mime];
        $dir = base_path('storage/uploads');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        if (!is_file($dir . DIRECTORY_SEPARATOR . $name)) {
            file_put_contents($dir . DIRECTORY_SEPARATOR . $name, $content, LOCK_EX);
        }

        return Response::json(['ok' => true, 'url' => '/media/' . $name]);
    }

    public function media(Request $request): Response
    {
        $name = (string) $request->route('name', '');
        if (!preg_match('/^img_[a-f0-9]{24}\.(jpg|png|webp|gif)$/', $name)) {
            return Response::html('Introuvable.', 404);
        }

        $path = base_path('storage/uploads') . DIRECTORY_SEPARATOR . $name;
        if (!is_file($path)) {
            return Response::html('Introuvable.', 404);
        }

        $mimes = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return new Response((string) file_get_contents($path), 200, [
            'Content-Type' => $mimes[$ext] ?? 'application/octet-stream',
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function establishSession(string $email, string $status): Response
    {
        $session = DeveloperAuth::createSession($email);
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        setcookie(DeveloperAuth::cookieName(), $session['token'], [
            'expires' => time() + $session['ttl'],
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        return Response::json([
            'ok' => true,
            'status' => $status,
            'csrf' => $session['csrf'],
            'message' => 'Mode développeur activé.',
        ]);
    }

    private function clearCookie(): void
    {
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        setcookie(DeveloperAuth::cookieName(), '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private function requireAuth(Request $request): array|Response
    {
        $current = DeveloperAuth::current();
        if (!$current) {
            return Response::json(['ok' => false, 'error' => 'unauthenticated', 'message' => 'Session développeur inactive.'], 401);
        }

        if (!DeveloperAuth::checkCsrf($current, $request->header('x-dev-csrf'))) {
            return Response::json(['ok' => false, 'error' => 'csrf', 'message' => 'Jeton de sécurité invalide. Rechargez la page.'], 403);
        }

        return $current;
    }

    private function clientIp(): string
    {
        return substr((string) ($_SERVER['REMOTE_ADDR'] ?? 'inconnu'), 0, 64);
    }

    private function log(string $message): void
    {
        $dir = base_path('storage/logs');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        file_put_contents($dir . '/developer.log', '[' . date('c') . '] ' . $message . "\n", FILE_APPEND | LOCK_EX);
    }
}
