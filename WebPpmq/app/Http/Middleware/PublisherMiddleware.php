<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PublisherMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated'], 401)
                : redirect()->route('login');
        }

        // Super admin
        $raw = strtolower((string)($user->role ?? ''));
        $isAdmin = ($raw === '1' || $raw === 'admin');

        if ($isAdmin) {
            if ($request->routeIs('user.dashboard') || str_starts_with($request->path(), 'U/')) {
                return redirect()->route('admin.dashboard');
            }
            return $next($request);
        }

        // --- (publisher/user) ---
        $routeSlug = $request->route('slug')
            ?? $request->route('publisher')
            ?? $request->route('publisher_slug');

        // Route umum tanpa slug (mis. /U/dashboard)
        if (!$routeSlug) {
            return $next($request);
        }

        // Validasi berbasis kolom publisher_slug (jika ada)
        if (isset($user->publisher_slug)) {
            if ((string)$user->publisher_slug !== (string)$routeSlug) {
                abort(403, 'Anda tidak berwenang ke penerbit ini.');
            }
            return $next($request);
        }
        return $next($request);
    }
}
