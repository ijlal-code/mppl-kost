<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kost (Superadmin): {{ $kost->nama }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- PERUBAHAN ROUTE: admin.kosts.update --}}
                <form action="{{ route('admin.kosts.update', $kost->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Nama Kost</label>
                        <input type="text" name="nama" value="{{ old('nama', $kost->nama) }}" required class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Harga (Per Bulan)</label>
                        <input type="number" name="harga" value="{{ old('harga', $kost->harga) }}" required class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Deskripsi Kost</label>
                        <textarea name="deskripsi" required rows="4" class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">{{ old('deskripsi', $kost->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Fasilitas</label>
                        <textarea name="fasilitas" required rows="3" class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">{{ old('fasilitas', $kost->fasilitas) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Kota / Kabupaten</label>
                            <input type="text" name="kota" value="{{ old('kota', $kost->alamatKost->kota ?? '') }}" required class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Kecamatan</label>
                            <input type="text" name="kecamatan" value="{{ old('kecamatan', $kost->alamatKost->kecamatan ?? '') }}" required class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Kelurahan / Desa</label>
                            <input type="text" name="kelurahan" value="{{ old('kelurahan', $kost->alamatKost->kelurahan ?? '') }}" required class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Alamat Jalan / Detail</label>
                        <textarea name="alamat" required rows="2" class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">{{ old('alamat', $kost->alamatKost->alamat ?? '') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div class="bg-blue-50 p-4 rounded-md border border-blue-200">
                            <label class="block text-gray-800 font-semibold mb-1">Sekitar Unsulbar?</label>
                            <select name="is_sekitar_unsulbar" class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm bg-white" required>
                                <option value="0" {{ old('is_sekitar_unsulbar', $kost->is_sekitar_unsulbar) == 0 ? 'selected' : '' }}>Tidak</option>
                                <option value="1" {{ old('is_sekitar_unsulbar', $kost->is_sekitar_unsulbar) == 1 ? 'selected' : '' }}>Ya</option>
                            </select>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-md border border-green-200">
                            <label class="block text-gray-800 font-semibold mb-1">Status Verifikasi</label>
                            <select name="is_verified" class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm bg-white" required>
                                <option value="0" {{ old('is_verified', $kost->is_verified) == 0 ? 'selected' : '' }}>Belum Diverifikasi</option>
                                <option value="1" {{ old('is_verified', $kost->is_verified) == 1 ? 'selected' : '' }}>Terverifikasi</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Nomor WhatsApp Pemilik</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $kost->whatsapp) }}" required class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Foto Kost</label>
                        <div class="mb-3">
                            <p class="text-sm text-gray-500 mb-1">Foto Saat Ini:</p>
                            @if($kost->foto)
                                <img src="{{ asset('storage/'.$kost->foto) }}" alt="Foto Kost Lama" class="w-48 h-32 object-cover rounded shadow border border-gray-200">
                            @else
                                <div class="w-48 h-32 bg-gray-100 flex items-center justify-center border border-gray-200 rounded text-gray-400 italic text-sm">
                                    Belum ada foto
                                </div>
                            @endif
                        </div>
                        <input type="file" name="foto" accept="image/*" class="w-full text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    
                    <div class="flex items-center gap-4 mt-8">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-md shadow transition">Update Data</button>
                        {{-- PERUBAHAN ROUTE: admin.kosts.index --}}
                        <a href="{{ route('admin.kosts.index') }}" class="text-gray-600 hover:text-gray-900 transition font-medium">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>