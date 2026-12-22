<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;

/**
 * Aturan siapa boleh melihat persona.
 * Persona buatan user (source = 'custom') bersifat privat: hanya pembuatnya (dan admin lewat halaman admin).
 * Persona lain (admin / tanpa source) terlihat seperti biasa.
 */
class PersonaVisibility
{
    /** Persona yang boleh dilihat user ini: semua persona non-custom + persona custom miliknya. */
    public static function forUser(Builder $query, ?int $userId): Builder
    {
        return $query->where(function ($q) use ($userId) {
            $q->whereNull('source')->orWhere('source', '!=', 'custom');
            if ($userId) {
                $q->orWhere('user_id', $userId);
            }
        });
    }

    /** Halaman publik (tanpa login): persona buatan user tidak pernah ditampilkan. */
    public static function publicOnly(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('source')->orWhere('source', '!=', 'custom');
        });
    }
}