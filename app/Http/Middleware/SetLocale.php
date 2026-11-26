<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Set locale berdasarkan session, default 'id'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', config('app.locale', 'id'));

        // Whitelist locale yang didukung
        $supported = ['id', 'en'];
        if (!in_array($locale, $supported, true)) {
            $locale = 'id';
        }

        App::setLocale($locale);

        return $next($request);
    }
}