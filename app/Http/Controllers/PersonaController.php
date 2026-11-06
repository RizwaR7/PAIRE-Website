<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = DB::table('personas')
            ->where('is_active', 1)
            ->select('id', 'name', 'description', 'created_at')
            ->orderByDesc('created_at')
            ->get();

        return view('personas.index', compact('personas'));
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