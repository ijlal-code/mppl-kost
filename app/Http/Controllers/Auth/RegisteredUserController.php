<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:pemilik kost,umum,mahasiswa unsulbar'],
        ], [
            // Pesan Error (Ditambahkan 'min' untuk password)
            'required'  => ':attribute tidak boleh kosong.',
            'string'    => ':attribute harus berupa teks.',
            'lowercase' => ':attribute harus menggunakan huruf kecil.',
            'max'       => ':attribute maksimal :max karakter.',
            'min'       => ':attribute minimal harus terdiri dari :min karakter.',
            'email'     => 'Format :attribute tidak valid.',
            'unique'    => ':attribute ini sudah terdaftar dan digunakan.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok dengan yang Anda masukkan.',
            'in'        => 'Pilihan :attribute tidak valid.',
        ], [
            // Nama Atribut
            'name'     => 'Nama Lengkap',
            'email'    => 'Alamat Email',
            'password' => 'Kata Sandi',
            'role'     => 'Peran Akun',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        event(new Registered($user));

        // Dialihkan langsung ke halaman login dengan membawa pesan 'status' agar muncul di halaman login
        return redirect()->route('login')->with('status', 'Pendaftaran akun berhasil! Silakan masuk menggunakan akun Anda.');
    }
}