<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

/**
 * An image path in the database is one of two kinds:
 *   "/images/products/a.jpg"  a file inside the Vue project (public/images). Demo photos use this.
 *   "products/abc.webp"       a file uploaded in the admin panel (storage/app/public).
 */
class ImageUrl
{
    public static function isFrontend(?string $path): bool
    {
        return $path !== null && (str_starts_with($path, '/') || str_starts_with($path, 'http'));
    }

    /** URL for the API (the Vue site). Frontend files stay relative, the browser asks the Vue site for them. */
    public static function api(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (self::isFrontend($path)) {
            return $path;
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $storage */
        $storage = Storage::disk(self::disk());

        return $storage->url(ltrim($path, '/'));
    }

    /** URL for the admin panel, which lives on another address than the Vue site. */
    public static function admin(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, '/')) {
            return rtrim(config('tibet.frontend_url'), '/').$path;
        }

        return self::api($path);
    }

    /** Only the files that were uploaded to storage (the ones we are allowed to delete). */
    public static function onlyStored(array $paths): array
    {
        return array_values(array_filter($paths, fn ($path) => $path && ! self::isFrontend($path)));
    }



    public static function disk(): string
    {
        return config('filesystems.default') === 's3' ? 's3' : 'public';
    }
}
