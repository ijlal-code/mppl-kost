<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        // 1. Gunakan eager loading untuk merelasikan user dan alamatKost sekaligus
        $query = Kost::with(['user', 'alamatKost']);

        // 2. LOGIKA FILTER UNTUK MAHASISWA UNSULBAR (Dipertahankan)
        if (Auth::check() && Auth::user()->role === 'mahasiswa unsulbar') {
            $query->where('is_sekitar_unsulbar', 1)
                  ->where('is_verified', 1);
        }

        // 3. Fitur Pencarian (Disesuaikan dengan tabel alamat)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                // Cari di tabel kosts (nama dan harga)
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('harga', 'like', "%{$search}%")
                  // Cari ke dalam tabel relasi alamats (alamatKost)
                  ->orWhereHas('alamatKost', function($qAlamat) use ($search) {
                      $qAlamat->where('alamat', 'like', "%{$search}%")
                              ->orWhere('kota', 'like', "%{$search}%")
                              ->orWhere('kecamatan', 'like', "%{$search}%")
                              ->orWhere('kelurahan', 'like', "%{$search}%");
                  });
            });
        }

        $kosts = $query->latest()->paginate(20);
        $kosts->appends($request->all());

        return view('welcome', compact('kosts'));
    }

    public function show(Kost $kost)
    {
        // Opsional Proteksi Tambahan: 
        // Cegah mahasiswa unsulbar mengakses paksa URL detail kost yang tidak terverifikasi/di luar area
        if (Auth::check() && Auth::user()->role === 'mahasiswa unsulbar') {
            if (!$kost->is_verified || !$kost->is_sekitar_unsulbar) {
                abort(404); // Munculkan halaman Not Found
            }
        }

        // Muat relasi sebelum dikirim ke view
        $kost->load(['user', 'alamatKost']);
        
        return view('kost.show', compact('kost'));
    }
}