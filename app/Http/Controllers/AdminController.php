<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // ==========================================
        // 1. QUERY UNTUK TABEL KOST (VERIFIKASI)
        // ==========================================
        $kostQuery = Kost::with('user')->latest();

        // Jika ada pencarian untuk kost
        if ($request->filled('search_kost')) {
            $searchKost = $request->search_kost;
            $kostQuery->where('nama', 'like', "%{$searchKost}%")
                      ->orWhere('kota', 'like', "%{$searchKost}%")
                      ->orWhere('kecamatan', 'like', "%{$searchKost}%");
        }

        // Paginate dengan nama parameter khusus 'kost_page'
        $allKosts = $kostQuery->paginate(10, ['*'], 'kost_page')->appends($request->query());

        // ==========================================
        // 2. QUERY UNTUK TABEL PENGGUNA (USER)
        // ==========================================
        $userQuery = User::where('role', '!=', 'superadmin')->withCount('kosts')->latest();

        // Jika ada filter role yang dipilih
        if ($request->filled('role')) {
            $userQuery->where('role', $request->role);
        }

        // Jika ada pencarian spesifik untuk nama/email user
        if ($request->filled('search_user')) {
            $searchUser = $request->search_user;
            $userQuery->where(function($q) use ($searchUser) {
                $q->where('name', 'like', "%{$searchUser}%")
                  ->orWhere('email', 'like', "%{$searchUser}%");
            });
        }

        // Paginate dengan nama parameter khusus 'user_page'
        $users = $userQuery->paginate(10, ['*'], 'user_page')->appends($request->query());

        return view('admin.dashboard', compact('users', 'allKosts'));
    }


    public function toggleVerify(Kost $kost)
    {
        $kost->update([
            'is_verified' => !$kost->is_verified
        ]);
        return redirect()->back()->with('success', 'Status verifikasi data kost berhasil diperbarui!');
    }

    public function destroyUser(User $user)
    {
        $user->kosts()->delete();
        $user->delete();
        return back()->with('success', 'User dan semua datanya berhasil dihapus.');
    }

    public function allKosts()
    {
        $kosts = Kost::with('user')->latest()->paginate(10);
        return view('admin.kosts', compact('kosts'));
    }

    public function destroyKost(Kost $kost)
    {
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
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'fasilitas' => 'required|string',
            'kota' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'alamat' => 'required|string',
            'is_sekitar_unsulbar' => 'required|boolean',
            'whatsapp' => 'required|string|regex:/^[0-9]+$/|min:10|max:20',
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka tanpa spasi atau karakter lain.',
        ]);

        $kost->update($request->all());

        return redirect()->route('admin.kosts.index')->with('success', 'Data kost berhasil diperbarui oleh Admin.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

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
            // Sesuaikan pilihan dengan yang kita buat di database & form register
            'role' => ['required', 'in:umum,mahasiswa unsulbar,superadmin'], 
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Profil user berhasil diperbarui.');
    }

    public function userKosts(User $user)
    {
        $kosts = Kost::where('user_id', $user->id)->with('user')->latest()->paginate(10);
        $title = "Kost Milik: " . $user->name;
        
        return view('admin.kosts', compact('kosts', 'title'));
    }
}