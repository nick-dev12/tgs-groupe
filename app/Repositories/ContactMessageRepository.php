<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ContactMessage;
use RuntimeException;

final class ContactMessageRepository
{
    public function save(ContactMessage $message): void
    {
        $directory = base_path('storage/messages');

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Le dossier de stockage des messages est indisponible.');
        }

        $line = json_encode($message->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) . PHP_EOL;
        $written = file_put_contents($directory . '/contact-messages.jsonl', $line, FILE_APPEND | LOCK_EX);

        if ($written === false) {
            throw new RuntimeException('Le message n’a pas pu être écrit.');
        }
    }
}
