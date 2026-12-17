<?php

namespace App\Support;

/**
 * Aturan kecocokan domain antara persona dan project.
 *
 * - Project tanpa domain, atau berdomain "other" (tidak ditentukan), cocok dengan semua persona.
 * - Persona tanpa domain cocok dengan semua project.
 * - Selain itu, domain keduanya harus sama.
 */
class Domains
{
    public static function slugs(): array
    {
        return config('domains.list', []);
    }

    public static function isValid(?string $slug): bool
    {
        return $slug !== null && in_array($slug, self::slugs(), true);
    }

    public static function personaFitsProject(?string $personaDomain, ?string $projectDomain): bool
    {
        $unspecified = config('domains.unspecified', 'other');

        if ($projectDomain === null || $projectDomain === '' || $projectDomain === $unspecified) {
            return true;
        }
        if ($personaDomain === null || $personaDomain === '') {
            return true;
        }

        return $personaDomain === $projectDomain;
    }
}