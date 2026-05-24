<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; // Wajib di-import untuk kelola file

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $roleFilter = $request->input('role');
        
        $usersQuery = User::where('role', '!=', 'superadmin')->withCount('kosts')->latest();

        if ($roleFilter) {
            $usersQuery->where('role', $roleFilter);
        }

        $users = $usersQuery->paginate(10, ['*'], 'users_page')->withQueryString();
        $allKosts = Kost::with('user')->latest()->paginate(10, ['*'], 'kosts_page')->withQueryString(); 
        
        return view('admin.dashboard', compact('users', 'allKosts', 'roleFilter'));
    }

    public function toggleVerify(Kost $kost)
    {
        $kost->update(['is_verified' => !$kost->is_verified]);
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
        // Menghapus foto dari folder storage jika kost dihapus
        if ($kost->foto && Storage::disk('public')->exists($kost->foto)) {
            Storage::disk('public')->delete($kost->foto);
        }
        
        $kost->delete();
        return back()->with('success', 'Kost berhasil dihapus.');
    }

    public function editKost(Kost $kost)
    {
        return view('admin.kost.edit', compact('kost'));
    }

    public function updateKost(Request $request, Kost $kost)
    {
        // 1. Validasi Input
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
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Validasi file gambar
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'foto.max' => 'Ukuran gambar maksimal adalah 2MB.',
        ]);

        $data = $request->all();

        // 2. Logika Upload & Ganti Foto Baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama agar tidak menumpuk di memori server
            if ($kost->foto && Storage::disk('public')->exists($kost->foto)) {
                Storage::disk('public')->delete($kost->foto);
            }
            
            // Simpan foto baru ke folder storage/app/public/kosts
            $data['foto'] = $request->file('foto')->store('kosts', 'public');
        }

        // 3. Update Data ke Database
        $kost->update($data);

        return redirect()->route('admin.kosts.index')->with('success', 'Data kost dan foto berhasil diperbarui.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'role' => ['required', 'in:umum,mahasiswa unsulbar,superadmin'], 
        ]);

        $user->update($request->only(['name', 'email', 'role']));
        return redirect()->route('admin.dashboard')->with('success', 'Profil user berhasil diperbarui.');
    }

    public function userKosts(User $user)
    {
        $kosts = Kost::where('user_id', $user->id)->with('user')->latest()->paginate(10);
        $title = "Kost Milik: " . $user->name;
        return view('admin.kosts', compact('kosts', 'title'));
    }
}