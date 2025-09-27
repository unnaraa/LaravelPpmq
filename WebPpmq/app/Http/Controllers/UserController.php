<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Dashboard user dengan slug
     * Contoh URL: /U/{slug}/dashboard
     */
    public function dashboard($slug)
    {
        $user = Auth::user();

        $totalArticles = Article::where('user_id', $user->id)->count();

        return view('user.dashboard', compact('totalArticles', 'slug'));
    }

    /**
     * Dashboard user tanpa slug
     * Contoh URL: /U/dashboard
     */
    public function index()
    {
        $user = Auth::user();

        $totalArticles = Article::where('user_id', $user->id)->count();

        return view('user.dashboard', compact('totalArticles'));
    }
}
