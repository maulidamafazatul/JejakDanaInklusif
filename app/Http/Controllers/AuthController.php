<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function form(Request $request)
    {
        if ($request->session()->has('admin_id')) {
            return redirect()->route('admin.index');
        }

        return view('admin.login'); // sesuaikan dengan lokasi login.blade.php
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string'],
        ]);

        $key = 'admin-login:'.Str::lower($data['username']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $detik = RateLimiter::availableIn($key);

            return back()->withInput($request->only('username'))
                ->withErrors(['password' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."]);
        }

        $admin = Admin::where('username', $data['username'])->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            RateLimiter::hit($key, 60);

            return back()->withInput($request->only('username'))
                ->withErrors(['password' => 'Username atau kata sandi salah.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate(); // cegah session fixation
        $request->session()->put('admin_id', $admin->id);

        return redirect()->intended(route('admin.index'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}