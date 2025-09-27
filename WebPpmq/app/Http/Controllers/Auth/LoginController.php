<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected function authenticated(Request $request, $user)
{
    // Pastikan user punya publisher_slug
    if (empty($user->publisher_slug)) {
        $base = \Illuminate\Support\Str::slug($user->name ?: strtok($user->email,'@')) ?: 'user';
        $slug = $base; $i = 1;
        while (\App\Models\User::where('publisher_slug',$slug)->where('id','!=',$user->id)->exists()) {
            $slug = $base.'-'.$i++;
        }
        $user->publisher_slug = $slug;
        $user->save();
    }

    // Redirect sesuai role (seperti sebelumnya)
    $raw  = strtolower((string)($user->role ?? ''));
    if ($raw === 'admin' || $raw === '1') {
        return redirect()->to(route('admin.dashboard'));
    }
    return redirect()->to(route('user.dashboard.slug', ['slug' => $user->publisher_slug]));
}



    protected function loggedOut(Request $request)
    {
        return redirect()->route('login');
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
