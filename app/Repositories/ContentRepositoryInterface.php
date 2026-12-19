<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\HomePage;
use App\Models\SiteSettings;

interface ContentRepositoryInterface
{
    public function site(): SiteSettings;

    public function home(): HomePage;

    public function services(): array;

    public function service(string $slug): ?array;
}
