<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\HomeLandingPage;
use App\Models\ProfileLandingPage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $home = HomeLandingPage::with('slides')->latest()->first();
        return view('site.home', compact('home'));
    }

    public function profile()
    {
        $profile = ProfileLandingPage::latest()->first();
        return view('site.profile', compact('profile'));
    }
}

