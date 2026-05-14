<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kost;
use Illuminate\Http\Request;
// Tambahkan di bagian atas file jika belum ada
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Dashboard: Melihat semua User
    public function dashboard()
    {
        // Ambil semua user kecuali superadmin itu sendiri
        $users = User::where('role', '!=', 'superadmin')->withCount('kosts')->latest()->paginate(10);
        return view('admin.dashboard', compact('users'));
    }

    // Menghapus User (serta kost miliknya)
    public function destroyUser(User $user)
    {
        $user->kosts()->delete(); // Hapus kost terkait
        $user->delete(); // Hapus akun user
        return back()->with('success', 'User dan semua datanya berhasil dihapus.');
    }

    // Melihat seluruh data kost dari semua user
    public function allKosts()
    {
        $kosts = Kost::with('user')->latest()->paginate(10);
        return view('admin.kosts', compact('kosts'));
    }

    // Superadmin: Hapus Kost User tertentu
    public function destroyKost(Kost $kost)
    {
        // Hapus foto jika ada (sesuaikan dengan logic KostController Anda jika pakai Storage)
        // Storage::disk('public')->delete($kost->foto);
        
        $kost->delete();
        return back()->with('success', 'Kost berhasil dihapus.');
    }

    public function editKost(Kost $kost)
    {
        return view('admin.kost.edit', compact('kost'));
    }

    public function updateKost(Request $request, Kost $kost)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'fasilitas' => 'required|string',
            'alamat' => 'required|string',
            'whatsapp' => 'required|string|max:15',
        ]);

        $kost->update($request->all());

        // Redirect kembali ke daftar kost milik user tersebut atau semua kost
        return redirect()->route('admin.kosts.index')->with('success', 'Data kost berhasil diperbarui oleh Admin.');
    }

    // Method untuk menampilkan form edit profil user
    public function editUser(User $user)
    {
        // Anda perlu membuat view 'admin.users.edit' untuk form edit data user
        return view('admin.users.edit', compact('user'));
    }

    // Memproses update data user
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'string', 
                'lowercase', 
                'email', 
                'max:255', 
                Rule::unique(User::class)->ignore($user->id)
            ],
            'role' => ['required', 'in:user,superadmin'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Profil user berhasil diperbarui.');
    }

    // Method untuk melihat Kost khusus milik satu user tertentu
    public function userKosts(User $user)
    {
        // Ambil kost khusus milik user tersebut
        $kosts = Kost::where('user_id', $user->id)->with('user')->latest()->paginate(10);
        
        // Kita bisa me-reuse view 'admin.kosts' yang sudah ada, 
        // tinggal kirimkan datanya ditambah variabel penanda nama user
        $title = "Kost Milik: " . $user->name;
        
        return view('admin.kosts', compact('kosts', 'title'));
    }
}