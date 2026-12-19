<?php

declare(strict_types=1);

namespace App\Models;

final class SiteSettings
{
    public function __construct(private readonly array $attributes)
    {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->attributes[$key] ?? $default;
    }

    public function brand(): array
    {
        return $this->attributes['brand'] ?? [];
    }

    public function navigation(): array
    {
        return $this->attributes['navigation'] ?? [];
    }

    public function contact(): array
    {
        return $this->attributes['contact'] ?? [];
    }

    public function footer(): array
    {
        return $this->attributes['footer'] ?? [];
    }

    public function socials(): array
    {
        return $this->attributes['socials'] ?? [];
    }

    public function toArray(): array
    {
        return $this->attributes;
    }
}
