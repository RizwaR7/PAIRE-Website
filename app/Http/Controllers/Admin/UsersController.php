<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    public function fetchData(Request $request)
    {
        $query = User::query()
            ->select('id', 'name', 'email', 'role', 'is_active', 'password_reset_requested_at', 'created_at')
            // Urutan: admin -> user yang minta reset password (paling lama menunggu di atas) -> lainnya
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 WHEN password_reset_requested_at IS NOT NULL THEN 1 ELSE 2 END")
            ->orderBy('password_reset_requested_at')
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate(15);
        $currentUserId = Auth::id();
        $totalAdmins = User::where('role', 'admin')->count();

        $data = collect($paginator->items())->map(function ($u) use ($currentUserId, $totalAdmins) {
            $isSelf = $u->id === $currentUserId;
            $isAdmin = $u->role === 'admin';
            $isLastAdmin = $isAdmin && $totalAdmins <= 1;

            return [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'role' => $u->role,
                'is_active' => (bool) $u->is_active,
                'created_at' => $u->created_at ? $u->created_at->format('d M Y H:i') : '-',
                'reset_requested' => !$isAdmin && $u->password_reset_requested_at !== null,
                'reset_requested_at' => $u->password_reset_requested_at
                    ? $u->password_reset_requested_at->format('d M Y H:i')
                    : null,
                'is_self' => $isSelf,
                'can_delete' => !$isSelf && !$isLastAdmin,
                'can_reset' => !$isSelf,
            ];
        });

        return response()->json([
            'data' => $data,
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'total' => $paginator->total(),
        ]);
    }

    /**
     * Jumlah permintaan reset password yang menunggu (untuk titik merah di sidebar).
     */
    public function pendingReset()
    {
        return response()->json([
            'count' => User::where('role', 'user')
                ->whereNotNull('password_reset_requested_at')
                ->count(),
        ]);
    }

    public function resetPassword(int $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'User tidak ditemukan.'], 404);
        }

        if ($user->id === Auth::id()) {
            return response()->json(['error' => 'Tidak bisa reset password diri sendiri. Gunakan halaman Profil.'], 403);
        }

        $defaultPassword = '12345678';
        $user->password = Hash::make($defaultPassword);
        $user->password_reset_requested_at = null; // permintaan selesai, titik merah hilang
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password ' . $user->name . ' berhasil direset ke "' . $defaultPassword . '".',
        ]);
    }

    public function destroy(int $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'User tidak ditemukan.'], 404);
        }

        if ($user->id === Auth::id()) {
            return response()->json(['error' => 'Tidak bisa menghapus akun sendiri.'], 403);
        }

        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return response()->json(['error' => 'Tidak bisa menghapus admin terakhir. Minimal harus ada 1 admin.'], 403);
            }
        }

        $userName = $user->name;

        // Hapus data terkait dulu (chat_sessions, dll.) — kalau ada FK tanpa cascade
        DB::table('chat_sessions')->where('user_id', $user->id)->delete();

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User "' . $userName . '" berhasil dihapus.',
        ]);
    }
}