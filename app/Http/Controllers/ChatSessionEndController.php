<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Mencatat waktu "Sesi Selesai" saat pengguna memilih Akhiri di pop-up halaman chat.
 * Memilih Pause tidak memanggil route ini (ended_at dibiarkan kosong).
 */
class ChatSessionEndController extends Controller
{
    public function __invoke(Request $request, ChatSession $chatSession): JsonResponse
    {
        // Hanya pemilik session
        abort_unless((int) $chatSession->user_id === (int) $request->user()->id, 404);

        // NOW() milik MySQL dipakai agar satu jam dengan chat_messages dan session_logs
        // (keduanya diisi MySQL), bukan jam Laravel (UTC).
        // updated_at diisi nilainya sendiri supaya ON UPDATE CURRENT_TIMESTAMP tidak menggesernya
        // (urutan session di sidebar mengikuti updated_at).
        DB::table('chat_sessions')
            ->where('id', $chatSession->getKey())
            ->update([
                'ended_at'   => DB::raw('NOW()'),
                'updated_at' => DB::raw('updated_at'),
            ]);

        return response()->json(['ok' => true]);
    }
}