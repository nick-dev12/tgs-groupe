<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Request;

final class ContactMessage
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $subject,
        public readonly string $message,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        $subject = trim((string) $request->input('subject', 'Demande de contact'));

        return new self(
            trim((string) $request->input('name', '')),
            trim((string) $request->input('email', '')),
            $subject !== '' ? $subject : 'Demande de contact',
            trim((string) $request->input('message', '')),
        );
    }

    public function validate(): array
    {
        $errors = [];

        if (mb_strlen($this->name) < 2) {
            $errors['name'] = 'Veuillez indiquer votre nom.';
        } elseif (mb_strlen($this->name) > 120) {
            $errors['name'] = 'Votre nom ne doit pas dépasser 120 caractères.';
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL) || mb_strlen($this->email) > 160) {
            $errors['email'] = 'Veuillez indiquer une adresse email valide.';
        }

        if (mb_strlen($this->subject) > 140) {
            $errors['subject'] = 'L’objet de la demande est trop long.';
        }

        if (mb_strlen($this->message) < 12) {
            $errors['message'] = 'Votre message doit contenir au moins 12 caractères.';
        } elseif (mb_strlen($this->message) > 3000) {
            $errors['message'] = 'Votre message ne doit pas dépasser 3000 caractères.';
        }

        return $errors;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
            'created_at' => date('c'),
        ];
    }
}
