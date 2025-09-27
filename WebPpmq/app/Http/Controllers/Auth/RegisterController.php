<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    use RegistersUsers;

    // (opsional) setelah register, biarkan LoginController yang atur redirect
    protected $redirectTo = '/login';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required','string','max:100'],
            'email'    => ['required','string','email','max:150','unique:users'],
            'password' => ['required','string','min:6','confirmed'],
            'username' => ['nullable','string','max:50','unique:users,username'],
            'phone'    => ['nullable','string','max:30'],
        ]);
    }

    protected function create(array $data)
    {
        // seed slug dari name / bagian depan email
        $seed = $data['name'] ?? (strstr($data['email'], '@', true) ?: 'user');

        // gunakan helper di model agar unik
        $slug = User::uniquePublisherSlug($seed);

        return User::create([
            'name'           => $data['name'],
            'email'          => $data['email'],
            'password'       => $data['password'],   // auto-hash oleh casts()
            'username'       => $data['username'] ?? null,
            'phone'          => $data['phone'] ?? null,
            'role'           => 'user',
            'publisher_slug' => $slug,
        ]);
    }
}
