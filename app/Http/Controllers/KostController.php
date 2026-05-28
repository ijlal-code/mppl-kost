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

        // Tambahkan with('alamatKost') agar data berelasi dimuat bersamaan (Eager Loading)
        $kosts = Kost::with('alamatKost')->where('user_id', Auth::id())->latest()->get();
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

        // 1. Simpan Data Kost
        $kost = Kost::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'fasilitas' => $request->fasilitas,
            'is_sekitar_unsulbar' => $request->is_sekitar_unsulbar,
            'is_verified' => 0, // Default 0 (Belum diverifikasi Superadmin)
            'foto' => $fotoPath,
            'whatsapp' => $request->whatsapp,
        ]);

        // 2. Simpan Data Alamat Relasi Kost
        $kost->alamatKost()->create([
            'kota' => $request->kota,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('dashboard')->with('success', 'Data kost berhasil ditambahkan!');
    }

    public function edit(Kost $kost)
    {
        if ($kost->user_id !== Auth::id()) abort(403);
        
        $kost->load('alamatKost'); // Muat data relasi alamat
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

        // 1. Update Tabel Kost
        $kost->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'fasilitas' => $request->fasilitas,
            'is_sekitar_unsulbar' => $request->is_sekitar_unsulbar,
            'whatsapp' => $request->whatsapp,
        ]);

        // 2. Update atau Buat Data Relasi Alamat
        $kost->alamatKost()->updateOrCreate(
            ['kost_id' => $kost->id],
            [
                'kota' => $request->kota,
                'kecamatan' => $request->kecamatan,
                'kelurahan' => $request->kelurahan,
                'alamat' => $request->alamat,
            ]
        );

        return redirect()->route('dashboard')->with('success', 'Data kost berhasil diubah!');
    }

    public function destroy(Kost $kost)
    {
        if ($kost->user_id !== Auth::id()) abort(403);
        if ($kost->foto) Storage::disk('public')->delete($kost->foto);
        
        // Data di tabel alamat otomatis terhapus karena 'onDelete cascade' pada database
        $kost->delete(); 

        return redirect()->route('dashboard')->with('success', 'Data kost berhasil dihapus!');
    }
}