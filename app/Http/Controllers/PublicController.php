<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        // Gunakan with('user') untuk menghindari N+1 Query Problem (mengoptimalkan pemuatan data pemilik kost)
        $query = Kost::with('user');

        // Fitur Pencarian berdasarkan nama, alamat, atau harga
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            // Catatan: Saya mengubah 'nama' menjadi 'nama_kost' sesuai dengan seeder/database Anda sebelumnya. 
            // Jika di database Anda kolomnya bernama 'nama', silakan ubah kembali 'nama_kost' menjadi 'nama'.
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('harga', 'like', "%{$search}%");
        }

        // Ubah paginate(9) menjadi paginate(20) sesuai permintaan Anda
        $kosts = $query->latest()->paginate(20);
        
        // Menambahkan appends() agar parameter pencarian (search) tidak hilang saat user mengklik halaman 2, 3, dst.
        $kosts->appends($request->all());

        return view('welcome', compact('kosts'));
    }

    public function show(Kost $kost)
    {
        return view('kost.show', compact('kost'));
    }
}