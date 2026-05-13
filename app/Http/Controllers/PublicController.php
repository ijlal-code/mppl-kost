<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Kost::query();

        // Fitur Pencarian berdasarkan nama, alamat, atau harga
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('harga', 'like', "%{$search}%");
        }

        $kosts = $query->latest()->paginate(9);
        return view('welcome', compact('kosts'));
    }

    public function show(Kost $kost)
    {
        return view('kost.show', compact('kost'));
    }
}