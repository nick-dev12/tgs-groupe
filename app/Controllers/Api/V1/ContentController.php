<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\ContentRepositoryInterface;

final class ContentController
{
    public function __construct(private readonly ContentRepositoryInterface $content)
    {
    }

    public function site(Request $request): Response
    {
        return Response::json([
            'data' => $this->content->site()->toArray(),
        ]);
    }

    public function home(Request $request): Response
    {
        return Response::json([
            'data' => $this->content->home()->toArray(),
        ]);
    }
}
