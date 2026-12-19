<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Core\Request;
use App\Core\Response;
use App\Models\ContactMessage;
use App\Repositories\ContactMessageRepository;
use Throwable;

final class ContactController
{
    public function __construct(private readonly ContactMessageRepository $messages)
    {
    }

    public function store(Request $request): Response
    {
        if (trim((string) $request->input('website', '')) !== '') {
            return $this->successResponse();
        }

        $message = ContactMessage::fromRequest($request);
        $errors = $message->validate();

        if ($errors !== []) {
            return Response::json([
                'message' => 'Certains champs doivent être corrigés.',
                'errors' => $errors,
            ], 422);
        }

        try {
            $this->messages->save($message);
        } catch (Throwable) {
            return Response::json([
                'message' => 'Le message n’a pas pu être enregistré pour le moment.',
            ], 500);
        }

        return $this->successResponse();
    }

    private function successResponse(): Response
    {
        return Response::json([
            'message' => 'Votre message a bien été envoyé. L’équipe Taysir vous répondra rapidement.',
        ], 201);
    }
}
