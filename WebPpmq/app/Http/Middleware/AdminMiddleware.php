<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
public function handle(Request $request, Closure $next): \Symfony\Component\HttpFoundation\Response
{
    $user = $request->user();
    if (!$user) return redirect()->route('login');

    $raw = strtolower((string)($user->role ?? ''));
    $isAdmin = ($raw === '1' || $raw === 'admin');

    if (!$isAdmin) {
        return redirect()->route('user.dashboard');
    }

    return $next($request);
}

}
