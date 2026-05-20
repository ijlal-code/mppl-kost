<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kost Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('kost.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Nama Kost</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('nama')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Harga (Per Bulan)</label>
                        <input type="number" name="harga" value="{{ old('harga') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('harga')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Deskripsi Kost</label>
                        <textarea name="deskripsi" required rows="4" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Fasilitas</label>
                        <textarea name="fasilitas" required rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('fasilitas') }}</textarea>
                        @error('fasilitas')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Kota / Kabupaten</label>
                            <input type="text" name="kota" value="{{ old('kota') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('kota')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Kecamatan</label>
                            <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('kecamatan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Kelurahan / Desa</label>
                            <input type="text" name="kelurahan" value="{{ old('kelurahan') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('kelurahan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Alamat Jalan / Detail Lengkap</label>
                        <textarea name="alamat" required rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4 bg-blue-50 p-4 rounded-md border border-blue-200">
                        <label class="block text-gray-800 font-semibold mb-1">Apakah Kost berada di sekitar kampus Unsulbar?</label>
                        <p class="text-sm text-blue-700 mb-3 italic">
                            Catatan kecil: Jika kost anda berada di sekitar unsulbar maka pilih ya untuk di verifikasi admin dan mudah ditemukan mahasiswa.
                        </p>
                        <select name="is_sekitar_unsulbar" class="w-full border-gray-300 rounded-md shadow-sm bg-white focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="0" {{ old('is_sekitar_unsulbar') == '0' ? 'selected' : '' }}>Tidak</option>
                            <option value="1" {{ old('is_sekitar_unsulbar') == '1' ? 'selected' : '' }}>Ya, berada di sekitar Unsulbar</option>
                        </select>
                        @error('is_sekitar_unsulbar')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Nomor WhatsApp Pemilik (Contoh : 08123456789)</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('whatsapp')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-1">Foto Kost (Opsional)</label>
                        <input type="file" name="foto" accept="image/*" class="w-full text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        @error('foto')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex items-center gap-4 mt-6">
                        <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded shadow hover:bg-blue-700 transition font-semibold">Simpan Data</button>
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 transition font-medium">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>