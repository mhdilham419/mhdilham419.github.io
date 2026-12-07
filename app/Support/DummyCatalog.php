<?php

namespace App\Support;

class DummyCatalog
{
    private static ?array $cache = null;

    private static function load(): array
    {
        if (self::$cache === null) {
            $path = base_path('database/data/catalog.json');
            $raw = file_get_contents($path);
            self::$cache = json_decode($raw ?: '{}', true) ?? [];
        }

        return self::$cache;
    }

    public static function company(): array
    {
        return self::load()['company'] ?? [];
    }

    public static function packages(): array
    {
        return self::load()['packages'] ?? [];
    }

    public static function findPackageBySlug(string $slug): ?array
    {
        foreach (self::packages() as $package) {
            if ($package['slug'] === $slug) {
                return $package;
            }
        }
        return null;
    }

    public static function cars(): array
    {
        return self::load()['cars'] ?? [];
    }

    public static function glampings(): array
    {
        return self::load()['glampings'] ?? [];
    }

    public static function testimonials(): array
    {
        return self::load()['testimonials'] ?? [];
    }

    public static function posts(): array
    {
        return self::load()['posts'] ?? [];
    }

    public static function findPostBySlug(string $slug): ?array
    {
        foreach (self::posts() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }
        return null;
    }
}
