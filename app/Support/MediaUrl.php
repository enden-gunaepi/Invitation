<?php

namespace App\Support;

class MediaUrl
{
    public static function resolve(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        $trimmed = trim($path);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        $clean = ltrim($trimmed, '/');

        if (str_starts_with($clean, 'assets/') || str_starts_with($clean, 'assets_invitation/') || str_starts_with($clean, 'images/') || str_starts_with($clean, 'templates/') || str_starts_with($clean, 'logo/')) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }
}
