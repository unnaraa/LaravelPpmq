<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalArticles = Article::count();
        // $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))->count();
        return view('dashboard', compact('totalUsers', 'totalArticles', 'activeUsers'));
    }
}
