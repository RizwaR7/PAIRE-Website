<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    /**
     * Ambil daftar persona aktif dalam format JSON untuk carousel landing.
     */
    public function personasJson()
    {
        $personas = DB::table('personas')
            ->where('is_active', 1)
            ->select('id', 'name', 'description', 'persona_json')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($p) {
                $json = json_decode($p->persona_json, true) ?? [];
                $identity = $json['identity'] ?? [];
                $background = $json['background'] ?? [];

                return [
                    'id' => $p->id,
                    'name' => $identity['name'] ?? $p->name,
                    'role' => $identity['role'] ?? '',
                    'occupation' => $identity['occupation'] ?? '',
                    'location' => $background['location'] ?? '',
                    'description' => $p->description ?? '',
                ];
            });

        return response()->json($personas);
    }
}