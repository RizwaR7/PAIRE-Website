<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ChatSessionController;
use App\Http\Controllers\ChatSessionEndController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\PersonaPreviewController;
use App\Http\Controllers\UserStoryController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectKnowledgeController;
use App\Http\Controllers\CustomPersonaController;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;

// ============================================================
// LOCALE SWITCHER (Bisa diakses tanpa login)
// ============================================================
Route::post('/locale/{lang}', function ($lang) {
    $supported = ['id', 'en'];
    if (in_array($lang, $supported, true)) {
        session(['locale' => $lang]);
    }
    return back();
})->name('locale.switch');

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

// Landing Persona JSON (untuk carousel)
Route::get('/landing/personas', [\App\Http\Controllers\LandingController::class, 'personasJson'])->name('landing.personas');

// ============================================================
// ROUTE TERPROTEKSI (Wajib Login)
// ============================================================
Route::middleware(['auth'])->group(function () {

    // Panduan
    Route::get('/panduan', function () {
        return view('guide.index');
    })->name('guide.index');

    // Dashboard PAIRE
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chat Sessions
    Route::get('/sessions', [ChatSessionController::class, 'index'])->name('sessions.index');
    Route::post('/sessions', [ChatSessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{chatSession}', [ChatSessionController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{chatSession}/messages', [ChatSessionController::class, 'send'])->name('sessions.messages.store');
    Route::patch('/sessions/{chatSession}/pin', [ChatSessionController::class, 'pin'])->name('sessions.pin');
    Route::patch('/sessions/{chatSession}/rename', [ChatSessionController::class, 'rename'])->name('sessions.rename');
    Route::delete('/sessions/{chatSession}', [ChatSessionController::class, 'destroy'])->name('sessions.destroy');
    Route::post('/sessions/{chatSession}/end', ChatSessionEndController::class)->name('sessions.end');

    // Chat send
    Route::post('/sessions/{id}/chat', [ChatController::class, 'send'])->name('chat.send');

    // Personas
    Route::get('/personas', [PersonaController::class, 'index'])->name('personas.index');
    Route::post('/personas/translate', [PersonaController::class, 'translate'])->name('personas.translate');
    Route::get('/personas/preview', [PersonaPreviewController::class, 'index'])->name('personas.preview');
    Route::get('/personas/{id}', [PersonaController::class, 'show'])->name('personas.show');

    // Persona buatan user (dari demografi + knowledge project)
    Route::get('/custom-personas/options', [CustomPersonaController::class, 'options'])->name('custom-personas.options');
    Route::post('/custom-personas', [CustomPersonaController::class, 'store'])->name('custom-personas.store');

    // User Story
    Route::get('/userstory', [UserStoryController::class, 'index'])->name('userstory.index');
    Route::get('/userstory/data', [UserStoryController::class, 'fetchData'])->name('userstory.data');
    Route::post('/userstory/generate', [UserStoryController::class, 'generate'])->name('userstory.generate');
    Route::delete('/userstory/{session}', [UserStoryController::class, 'destroy'])->name('userstory.destroy');
    Route::get('/userstory/{session}/details', [UserStoryController::class, 'details'])->name('userstory.details');

    // ============================================================
    // Project Management (User)
    // ============================================================
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('show');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::patch('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');

        // Knowledge milik project (unggah, daftar/status, hapus)
        Route::get('/{project}/knowledge', [ProjectKnowledgeController::class, 'index'])->name('knowledge.index');
        Route::post('/{project}/knowledge', [ProjectKnowledgeController::class, 'store'])->name('knowledge.store');
        Route::delete('/{project}/knowledge/{document}', [ProjectKnowledgeController::class, 'destroy'])
            ->whereNumber('document')->name('knowledge.destroy');
    });

    // Export PDF
    Route::get('/sessions/{id}/export/transcript', [ExportController::class, 'transcript'])
        ->name('export.transcript');
    Route::get('/sessions/{id}/export/user-story', [ExportController::class, 'userStory'])
        ->name('export.user-story');
    Route::get('/sessions/{id}/export/log-metrics', [ExportController::class, 'logMetrics'])
        ->name('export.log-metrics');
    Route::get('/sessions/{chatSession}/export', [ChatSessionController::class, 'export'])
        ->name('sessions.export');
    Route::get('/userstory/{session}/export-pdf', [UserStoryController::class, 'exportPdf'])
        ->name('userstory.export-pdf');

    // ============================================================
    // ADMIN ROUTES
    // ============================================================
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Admin Profile
        Route::get('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'destroy'])->name('profile.destroy');

        // Metric Log (admin)
        Route::get('/metric-logs', [\App\Http\Controllers\Admin\MetricLogController::class, 'index'])
            ->name('metric-logs.index');
        Route::get('/metric-logs/data', [\App\Http\Controllers\Admin\MetricLogController::class, 'fetchData'])
            ->name('metric-logs.data');
        Route::get('/metric-logs/{sessionId}/download', [\App\Http\Controllers\Admin\MetricLogController::class, 'download'])
            ->name('metric-logs.download');

        // Chat Session Management
        Route::get('/chat', [\App\Http\Controllers\Admin\AdminChatController::class, 'index'])
            ->name('chat.index');
        Route::get('/chat/data', [\App\Http\Controllers\Admin\AdminChatController::class, 'fetchData'])
            ->name('chat.data');
        Route::get('/chat/{session}', [\App\Http\Controllers\Admin\AdminChatController::class, 'show'])
            ->name('chat.show');
        Route::delete('/chat/{session}', [\App\Http\Controllers\Admin\AdminChatController::class, 'destroy'])
            ->name('chat.destroy');
        Route::get('/chat/{session}/download-transcript', [\App\Http\Controllers\Admin\AdminChatController::class, 'downloadTranscript'])
            ->name('chat.download-transcript');

        // User Story Management
        Route::get('/userstory', [\App\Http\Controllers\Admin\AdminUserStoryController::class, 'index'])
            ->name('userstory.index');
        Route::get('/userstory/data', [\App\Http\Controllers\Admin\AdminUserStoryController::class, 'fetchData'])
            ->name('userstory.data');
        Route::get('/userstory/{session}/details', [\App\Http\Controllers\Admin\AdminUserStoryController::class, 'details'])
            ->name('userstory.details');
        Route::delete('/userstory/{session}', [\App\Http\Controllers\Admin\AdminUserStoryController::class, 'destroy'])
            ->name('userstory.destroy');
        Route::get('/userstory/{session}/download', [\App\Http\Controllers\Admin\AdminUserStoryController::class, 'downloadPdf'])
            ->name('userstory.download');

        // Persona Management
        Route::prefix('persona')->name('persona.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PersonaController::class, 'index'])
                ->name('index');
            Route::get('/data', [\App\Http\Controllers\Admin\PersonaController::class, 'fetchData'])
                ->name('data');
            Route::get('/{id}', [\App\Http\Controllers\Admin\PersonaController::class, 'show'])
                ->name('show');
            Route::post('/', [\App\Http\Controllers\Admin\PersonaController::class, 'store'])
                ->name('store');
            Route::patch('/{id}/domain', [\App\Http\Controllers\Admin\PersonaController::class, 'updateDomain'])
                ->name('domain');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\PersonaController::class, 'destroy'])
                ->name('destroy');
            Route::post('/translate', [\App\Http\Controllers\Admin\PersonaController::class, 'translate'])
                ->name('translate');
        });

        // Knowledge Base Management
        Route::prefix('knowledge')->name('knowledge.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\KnowledgeController::class, 'index'])
                ->name('index');
            Route::get('/data', [\App\Http\Controllers\Admin\KnowledgeController::class, 'fetchData'])
                ->name('data');
            Route::post('/upload', [\App\Http\Controllers\Admin\KnowledgeController::class, 'upload'])
                ->name('upload');
            Route::get('/{id}/file', [\App\Http\Controllers\Admin\KnowledgeController::class, 'preview'])
                ->name('preview');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\KnowledgeController::class, 'destroy'])
                ->name('destroy');
        });

        // Users Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\UsersController::class, 'index'])
                ->name('index');
            Route::get('/data', [\App\Http\Controllers\Admin\UsersController::class, 'fetchData'])
                ->name('data');
            Route::get('/pending-reset', [\App\Http\Controllers\Admin\UsersController::class, 'pendingReset'])
                ->name('pending-reset');
            Route::post('/{id}/reset-password', [\App\Http\Controllers\Admin\UsersController::class, 'resetPassword'])
                ->name('reset-password');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\UsersController::class, 'destroy'])
                ->name('destroy');
        });

        // Project Management
        Route::prefix('projects')->name('projects.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminProjectController::class, 'index'])->name('index');
            Route::get('/data', [\App\Http\Controllers\Admin\AdminProjectController::class, 'fetchData'])->name('data');
            Route::get('/{project}', [\App\Http\Controllers\Admin\AdminProjectController::class, 'show'])->name('show');
            Route::delete('/{project}', [\App\Http\Controllers\Admin\AdminProjectController::class, 'destroy'])->name('destroy');
        });

        // Landing (admin view)
        Route::get('/', function () {
            return view('landing.index');
        })->name('home');

        Route::get('/landing/personas', [\App\Http\Controllers\LandingController::class, 'personasJson'])
            ->name('landing.personas');
    });

});

require __DIR__.'/auth.php';