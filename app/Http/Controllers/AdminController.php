<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::where('role', '!=', 'superadmin')->withCount('kosts')->latest()->paginate(10);
        $allKosts = Kost::with('user')->latest()->get(); 
        return view('admin.dashboard', compact('users', 'allKosts'));
    }

    public function toggleVerify(Kost $kost)
    {
        $kost->update(['is_verified' => !$kost->is_verified]);
        return redirect()->back()->with('success', 'Status verifikasi kost berhasil diperbarui!');
    }

    public function allKosts()
    {
        $kosts = Kost::with('user')->latest()->paginate(10);
        return view('admin.kosts', compact('kosts'));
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
            'deskripsi' => 'required|string',
            'fasilitas' => 'required|string',
            'kota' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'alamat' => 'required|string',
            'is_sekitar_unsulbar' => 'required|boolean',
            'is_verified' => 'required|boolean',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'whatsapp' => 'required|string|regex:/^[0-9]+$/|min:10|max:15',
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
            'kota' => $request->kota,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'alamat' => $request->alamat,
            'is_sekitar_unsulbar' => $request->is_sekitar_unsulbar,
            'is_verified' => $request->is_verified,
            'whatsapp' => $request->whatsapp,
            'foto' => $kost->foto
        ]);

        return redirect()->route('admin.kosts.index')->with('success', 'Data kost berhasil diperbarui oleh Admin.');
    }

    public function destroyKost(Kost $kost)
    {
        if ($kost->foto) Storage::disk('public')->delete($kost->foto);
        $kost->delete();
        return back()->with('success', 'Kost berhasil dihapus oleh Admin.');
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
            'role' => ['required', 'in:pemilik kost,umum,mahasiswa unsulbar,superadmin'],
        ]);

        $user->update($request->only('name', 'email', 'role'));
        return redirect()->route('admin.dashboard')->with('success', 'Profil user berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        foreach($user->kosts as $kost) {
            if ($kost->foto) Storage::disk('public')->delete($kost->foto);
        }
        $user->kosts()->delete();
        $user->delete();
        return back()->with('success', 'User dan semua data propertinya berhasil dihapus.');
    }

    public function userKosts(User $user)
    {
        $kosts = Kost::where('user_id', $user->id)->with('user')->latest()->paginate(10);
        $title = "Kost Milik: " . $user->name;
        return view('admin.kosts', compact('kosts', 'title'));
    }
}