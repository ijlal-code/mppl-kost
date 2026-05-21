<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KostController extends Controller
{
    public function index()
    {
        // Proteksi Inti: Jika bukan pemilik kost, tolak akses dan balikkan ke halaman beranda utama
        if (Auth::user()->role !== 'pemilik kost') {
            return redirect()->route('home');
        }

        $kosts = Kost::where('user_id', Auth::id())->latest()->get();
        return view('kost.dashboard', compact('kosts')); 
    }

    public function create()
    {
        return view('kost.create');
    }

    public function store(Request $request)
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
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'whatsapp' => 'required|string|regex:/^[0-9]+$/|min:12|max:13',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('kost_fotos', 'public');
        }

        Kost::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'fasilitas' => $request->fasilitas,
            'kota' => $request->kota,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'alamat' => $request->alamat,
            'is_sekitar_unsulbar' => $request->is_sekitar_unsulbar,
            'is_verified' => 0, // Default 0 (Belum diverifikasi Superadmin)
            'foto' => $fotoPath,
            'whatsapp' => $request->whatsapp,
        ]);

        return redirect()->route('dashboard')->with('success', 'Data kost berhasil ditambahkan!');
    }

    public function edit(Kost $kost)
    {
        if ($kost->user_id !== Auth::id()) abort(403);
        return view('kost.edit', compact('kost'));
    }

    public function update(Request $request, Kost $kost)
    {
        if ($kost->user_id !== Auth::id()) abort(403);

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
            'kota' => $request->kota,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'alamat' => $request->alamat,
            'is_sekitar_unsulbar' => $request->is_sekitar_unsulbar,
            'whatsapp' => $request->whatsapp,
        ]);

        return redirect()->route('dashboard')->with('success', 'Data kost berhasil diubah!');
    }

    public function destroy(Kost $kost)
    {
        if ($kost->user_id !== Auth::id()) abort(403);
        if ($kost->foto) Storage::disk('public')->delete($kost->foto);
        $kost->delete();

        return redirect()->route('dashboard')->with('success', 'Data kost berhasil dihapus!');
    }
}