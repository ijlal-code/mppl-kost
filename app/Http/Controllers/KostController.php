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
        $kosts = Kost::where('user_id', Auth::id())->latest()->get();
        return view('kost.dashboard', compact('kosts')); 
    }

    public function create()
    {
        return view('kost.create');
    }

    public function store(Request $request)
    {
        // 1. Ubah validasi foto menjadi 'nullable'
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'deskripsi' => 'required|string', 
            'fasilitas' => 'required|string',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Diubah menjadi nullable
            'whatsapp' => 'required|string|max:20',
        ]);

        // 2. Cek apakah ada file foto yang diunggah
        $fotoPath = null; // Default null jika tidak ada foto
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('kost_fotos', 'public');
        }

        Kost::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'fasilitas' => $request->fasilitas,
            'alamat' => $request->alamat,
            'foto' => $fotoPath, // Akan menyimpan path atau null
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
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Di bagian update ini sudah nullable
            'whatsapp' => 'required|string|max:20',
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
            'alamat' => $request->alamat,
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