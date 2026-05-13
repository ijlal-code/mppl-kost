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
        $kosts = Kost::where('user_id', Auth::id())->latest()->paginate(10);
        return view('dashboard', compact('kosts'));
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
            'fasilitas' => 'required|string',
            'alamat' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'whatsapp' => 'required|string|max:20',
        ]);

        $fotoPath = $request->file('foto')->store('kost_fotos', 'public');

        Kost::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'harga' => $request->harga,
            'fasilitas' => $request->fasilitas,
            'alamat' => $request->alamat,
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
            'fasilitas' => 'required|string',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'whatsapp' => 'required|string|max:20',
        ]);

        if ($request->hasFile('foto')) {
            if ($kost->foto) Storage::disk('public')->delete($kost->foto);
            $kost->foto = $request->file('foto')->store('kost_fotos', 'public');
        }

        $kost->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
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