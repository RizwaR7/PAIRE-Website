<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\UserStoryController;
use Illuminate\Support\Facades\Route;

// Root redirect ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    
    // Dashboard PAIRE
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Sessions (Chat)
    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
    Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{id}', [SessionController::class, 'show'])->name('sessions.chat');
    Route::patch('/sessions/{id}', [SessionController::class, 'rename'])->name('sessions.rename');
    Route::delete('/sessions/{id}', [SessionController::class, 'destroy'])->name('sessions.destroy');

    // Chat send
    Route::post('/sessions/{id}/chat', [ChatController::class, 'send'])->name('chat.send');

    // Personas
    Route::get('/personas', [PersonaController::class, 'index'])->name('personas.index');
    Route::get('/personas/{id}', [PersonaController::class, 'show'])->name('personas.show');

    // User Story
    Route::get('/userstory', [UserStoryController::class, 'index'])->name('userstory.index');
    Route::post('/userstory/generate', [UserStoryController::class, 'generate'])->name('userstory.generate');

    // Knowledge
    Route::get('/knowledge', function () {
        return view('knowledge.index');
    })->name('knowledge.index');
});

require __DIR__.'/auth.php';