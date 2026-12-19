<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\HomePage;
use App\Models\SiteSettings;

final class FileContentRepository implements ContentRepositoryInterface
{
    public function __construct(private readonly string $dataPath)
    {
    }

    public function site(): SiteSettings
    {
        return new SiteSettings($this->read('site.php'));
    }

    public function home(): HomePage
    {
        return new HomePage($this->read('home.php'));
    }

    public function services(): array
    {
        return $this->read('services.php');
    }

    public function service(string $slug): ?array
    {
        $services = $this->services();
        $service = $services[$slug] ?? null;
        return is_array($service) ? $service : null;
    }

    private function read(string $file): array
    {
        $path = rtrim($this->dataPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file;
        $data = is_file($path) ? require $path : [];
        return is_array($data) ? $data : [];
    }
}
