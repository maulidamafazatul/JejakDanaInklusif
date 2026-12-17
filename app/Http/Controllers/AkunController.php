<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.akun', [
            'admins' => Admin::orderBy('nama')->get(),
            'saya' => $request->attributes->get('admin'),
        ]);
    }

    public function ubahPassword(Request $request)
    {
        $admin = $request->attributes->get('admin');

        $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($request->input('password_lama'), $admin->password)) {
            return back()->withErrors(['password_lama' => 'Kata sandi lama salah.']);
        }

        $admin->update(['password' => Hash::make($request->input('password'))]);
        $request->session()->regenerate();

        return back()->with('status', 'Kata sandi berhasil diperbarui.');
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'username' => ['required', 'alpha_dash', 'max:40', 'unique:admins,username'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        Admin::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('status', 'Admin baru ditambahkan.');
    }

    public function hapus(Request $request, Admin $admin)
    {
        if ($admin->id === $request->attributes->get('admin')->id) {
            return back()->withErrors(['hapus' => 'Anda tidak bisa menghapus akun sendiri.']);
        }

        $admin->delete(); // sesi admin yang dihapus otomatis tidak berlaku lagi

        return back()->with('status', 'Admin dihapus.');
    }
}