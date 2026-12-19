<?php

declare(strict_types=1);

namespace App\Models;

final class HomePage
{
    public function __construct(private readonly array $sections)
    {
    }

    public function section(string $key, array $default = []): array
    {
        return $this->sections[$key] ?? $default;
    }

    public function all(): array
    {
        return $this->sections;
    }

    public function toArray(): array
    {
        return $this->sections;
    }
}
