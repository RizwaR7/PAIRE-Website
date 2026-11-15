<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ChatSessionController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\UserStoryController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;

// ============================================================
// GOOGLE OAUTH (Di luar auth — bisa diakses tanpa login)
// ============================================================
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

// ============================================================
// ROUTE HOME / LANDING PAGE (Bisa diakses tanpa login)
// ============================================================
Route::get('/', function () {
    return view('landing.index');
})->name('home');

// ============================================================
// ROUTE TERPROTEKSI (Wajib Login)
// ============================================================
Route::middleware(['auth'])->group(function () {

    // Dashboard PAIRE
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chat Sessions (Menggunakan Controller Baru)
    Route::get('/sessions', [ChatSessionController::class, 'index'])->name('sessions.index');          // chat baru (draft)
    Route::post('/sessions', [ChatSessionController::class, 'store'])->name('sessions.store');         // buat session + pesan pertama
    Route::get('/sessions/{chatSession}', [ChatSessionController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{chatSession}/messages', [ChatSessionController::class, 'send'])->name('sessions.messages.store');
    Route::patch('/sessions/{chatSession}/pin', [ChatSessionController::class, 'pin'])->name('sessions.pin');
    Route::patch('/sessions/{chatSession}/rename', [ChatSessionController::class, 'rename'])->name('sessions.rename');
    Route::delete('/sessions/{chatSession}', [ChatSessionController::class, 'destroy'])->name('sessions.destroy');

    // Chat send
    Route::post('/sessions/{id}/chat', [ChatController::class, 'send'])->name('chat.send');

    // Personas
    Route::get('/personas', [PersonaController::class, 'index'])->name('personas.index');
    Route::get('/personas/{id}', [PersonaController::class, 'show'])->name('personas.show');

    // User Story
    Route::get('/userstory', [UserStoryController::class, 'index'])->name('userstory.index');
    
    // API untuk Tabel (Pagination AJAX)
    Route::get('/userstory/data', [UserStoryController::class, 'fetchData'])->name('userstory.data');
    
    // Aksi Upload & Ekstrak
    Route::post('/userstory/generate', [UserStoryController::class, 'generate'])->name('userstory.generate');
    
    // Aksi Hapus & Penilaian
    Route::delete('/userstory/{session}', [UserStoryController::class, 'destroy'])->name('userstory.destroy');
    Route::post('/userstory/{session}/evaluate', [UserStoryController::class, 'evaluate'])->name('userstory.evaluate');


    
    // Detail User Story (Untuk Modal)
    Route::get('/userstory/{session}/details', [UserStoryController::class, 'details'])->name('userstory.details');

    // ============================================================
    // Export PDF
    // ============================================================
    Route::get('/sessions/{id}/export/transcript', [ExportController::class, 'transcript'])
        ->name('export.transcript');
    Route::get('/sessions/{id}/export/user-story', [ExportController::class, 'userStory'])
        ->name('export.user-story');
    Route::get('/sessions/{id}/export/log-metrics', [ExportController::class, 'logMetrics'])
        ->name('export.log-metrics');
    Route::get('/sessions/{chatSession}/export', [ChatSessionController::class, 'export'])
        ->name('sessions.export');
        // Aksi Export PDF US
    Route::get('/userstory/{session}/export-pdf', [UserStoryController::class, 'exportPdf'])
        ->name('userstory.export-pdf');
});

require __DIR__.'/auth.php';
