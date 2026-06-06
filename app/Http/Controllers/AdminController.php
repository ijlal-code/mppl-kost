<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
     public function dashboard(Request $request)
    {
        $kostQuery = Kost::with(['user', 'alamatKost']);
        
        if ($request->has('search_kost') && $request->search_kost != '') {
            $searchKost = $request->search_kost;
            $kostQuery->where('nama', 'like', "%{$searchKost}%")
                      ->orWhereHas('alamatKost', function($q) use ($searchKost) {
                          $q->where('kota', 'like', "%{$searchKost}%")
                            ->orWhere('kecamatan', 'like', "%{$searchKost}%");
                      });
        }

        if (isset($request->filter_unsulbar) && $request->filter_unsulbar !== '') {
            $kostQuery->where('is_sekitar_unsulbar', $request->filter_unsulbar);
        }

        if (isset($request->filter_verified) && $request->filter_verified !== '') {
            $kostQuery->where('is_verified', $request->filter_verified);
        }

        $allKosts = $kostQuery->latest()->paginate(10, ['*'], 'kost_page')->appends($request->all());

        $userQuery = User::withCount('kosts'); 
        
        if ($request->has('role') && $request->role != '') {
            $userQuery->where('role', $request->role);
        }
        
        if ($request->has('search_user') && $request->search_user != '') {
            $searchUser = $request->search_user;
            $userQuery->where(function($q) use ($searchUser) {
                $q->where('name', 'like', "%{$searchUser}%")
                  ->orWhere('email', 'like', "%{$searchUser}%");
            });
        }
        $users = $userQuery->latest()->paginate(5, ['*'], 'user_page')->appends($request->all());

        return view('admin.dashboard', compact('allKosts', 'users'));
    }

    public function toggleVerify(Kost $kost)
    {
        $kost->update(['is_verified' => !$kost->is_verified]);
        $status = $kost->is_verified ? 'diverifikasi' : 'dibatalkan verifikasinya';
        return back()->with('success', "Status kost berhasil {$status}.");
    }

    // FUNGSI BARU: Tolak Verifikasi
    public function rejectVerify(Kost $kost)
    {
        // Ubah menjadi Kost Umum dan belum terverifikasi
        $kost->update([
            'is_verified' => 0,
            'is_sekitar_unsulbar' => 0
        ]);
        
        return back()->with('success', 'Verifikasi ditolak. Kost tersebut sekarang beralih menjadi Kost Umum.');
    }

    public function allKosts(Request $request)
    {
        $query = Kost::with(['user', 'alamatKost']);
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }
        
        $kosts = $query->latest()->paginate(10);
        return view('admin.kosts', compact('kosts'));
    }

    public function editKost(Kost $kost)
    {
        $kost->load('alamatKost'); 
        return view('admin.kost.edit', compact('kost'));
    }

    public function updateKost(Request $request, Kost $kost)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'deskripsi' => 'required|string', 
            'fasilitas' => 'required|string',
            'kota' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'alamat' => 'required|string',
            'is_sekitar_unsulbar' => 'required|boolean',
            'is_verified' => 'required|boolean',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'whatsapp' => 'required|string|regex:/^[0-9]+$/|min:12|max:13',
        ]);

        if ($request->hasFile('foto')) {
            if ($kost->foto) Storage::disk('public')->delete($kost->foto);
            $kost->foto = $request->file('foto')->store('kost_fotos', 'public');
        }

        $kost->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'fasilitas' => $request->fasilitas,
            'is_sekitar_unsulbar' => $request->is_sekitar_unsulbar,
            'is_verified' => $request->is_verified,
            'whatsapp' => $request->whatsapp,
        ]);
        
        $kost->alamatKost()->updateOrCreate(
            ['kost_id' => $kost->id],
            [
                'kota' => $request->kota,
                'kecamatan' => $request->kecamatan,
                'kelurahan' => $request->kelurahan,
                'alamat' => $request->alamat,
            ]
        );

        return redirect()->route('admin.kosts.index')->with('success', 'Data kost berhasil diperbarui.');
    }

    public function destroyKost(Kost $kost)
    {
        if ($kost->foto) Storage::disk('public')->delete($kost->foto);
        $kost->delete(); 
        return back()->with('success', 'Kost berhasil dihapus.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:pencari kost,pemilik kost,superadmin,mahasiswa unsulbar,umum',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    public function userKosts(User $user)
    {
        $kosts = Kost::with('alamatKost')->where('user_id', $user->id)->latest()->paginate(10);
        return view('admin.kosts', compact('kosts')); 
    }
}