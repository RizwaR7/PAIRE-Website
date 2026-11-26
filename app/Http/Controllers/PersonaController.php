<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = DB::table('personas')
            ->where('is_active', 1)
            ->select('id', 'name', 'description', 'version', 'is_active', 'created_at')
            ->orderByDesc('created_at')
            ->get();

        // Data siap-pakai untuk Alpine (card grid)
        $personasJson = $personas->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'description' => $p->description,
            'version' => $p->version ?? 'v1',
            'is_active' => (bool) $p->is_active,
        ])->values();

        return view('personas.index', compact('personas', 'personasJson'));
    }

    public function show(int $id)
    {
        $persona = DB::table('personas')
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$persona) {
            abort(404);
        }

        $personaData = json_decode($persona->persona_json, true);

        return view('personas.show', compact('persona', 'personaData'));
    }
}