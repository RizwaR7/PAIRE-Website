<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\IsAdmin::class,
        ]);

        // Jika sudah login lalu membuka /login atau /register lagi:
        // admin ke dashboard admin, user biasa ke halaman utama.
        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request) {
            return $request->user()?->role === 'admin'
                ? route('admin.dashboard')
                : route('home');
        });

        // SetLocale: baca session('locale') di setiap request web
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();