<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class BaseController extends Controller
{
    public function index()
    {
        $totalUsers    = User::count();       
        $totalArticles = Article::count();    

        return view('admin.dashboard', compact('totalUsers', 'totalArticles'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
