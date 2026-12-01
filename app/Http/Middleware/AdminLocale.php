<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('admin.*', 'register', 'register.*', 'password.*')) {
            $locale = $request->session()->get('admin_locale', 'fr');
            app()->setLocale(in_array($locale, ['fr', 'en'], true) ? $locale : 'fr');
        }

        return $next($request);
    }
}
