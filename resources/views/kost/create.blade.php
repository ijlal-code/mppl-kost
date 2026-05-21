<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kost Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route('kost.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="nama" value="Nama Kost" />
                        <x-text-input id="nama" name="nama" type="text" class="block mt-1 w-full" :value="old('nama')" required />
                    </div>
                    <div>
                        <x-input-label for="harga" value="Harga per Bulan (Rp)" />
                        <x-text-input id="harga" name="harga" type="number" class="block mt-1 w-full" :value="old('harga')" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="kota" value="Kota / Kabupaten" />
                            <x-text-input id="kota" name="kota" type="text" class="block mt-1 w-full" :value="old('kota')" required />
                        </div>
                        <div>
                            <x-input-label for="kecamatan" value="Kecamatan" />
                            <x-text-input id="kecamatan" name="kecamatan" type="text" class="block mt-1 w-full" :value="old('kecamatan')" required />
                        </div>
                        <div>
                            <x-input-label for="kelurahan" value="Kelurahan / Desa" />
                            <x-text-input id="kelurahan" name="kelurahan" type="text" class="block mt-1 w-full" :value="old('kelurahan')" required />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="alamat" value="Alamat Lengkap (Nama Jalan / Nomor Rumah)" />
                        <textarea id="alamat" name="alamat" class="w-full border-gray-300 rounded-md shadow-sm block mt-1" rows="2" required>{{ old('alamat') }}</textarea>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-md border border-blue-200">
                        <label class="block font-bold text-gray-800 text-sm">Apakah Kost berada di sekitar kampus Unsulbar?</label>
                        <p class="text-xs text-blue-700 my-1 italic">Catatan kecil: jika kost anda berada di sekitar unsulbar maka pilih ya untuk di verifikasi admin dan mudah ditemukan mahasiswa</p>
                        <select name="is_sekitar_unsulbar" class="w-full border-gray-300 rounded-md shadow-sm mt-1 bg-white" required>
                            <option value="0">Tidak</option>
                            <option value="1">Ya, Berada di Sekitar Unsulbar</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="whatsapp" value="Nomor WhatsApp Pemilik" />
                        <x-text-input id="whatsapp" name="whatsapp" type="text" class="block mt-1 w-full" :value="old('whatsapp')" required placeholder="Contoh: 0812345678" />
                    </div>
                    <div>
                        <x-input-label for="fasilitas" value="Fasilitas" />
                        <textarea id="fasilitas" name="fasilitas" class="w-full border-gray-300 rounded-md shadow-sm block mt-1" rows="2" required>{{ old('fasilitas') }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="deskripsi" value="Deskripsi Kost" />
                        <textarea id="deskripsi" name="deskripsi" class="w-full border-gray-300 rounded-md shadow-sm block mt-1" rows="3" required>{{ old('deskripsi') }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="foto" value="Foto Kost" />
                        <input type="file" name="foto" id="foto" class="block mt-1 w-full text-sm text-gray-600" accept="image/*">
                    </div>
                    <div class="flex items-center gap-4 pt-4">
                        <x-primary-button class="bg-blue-600 hover:bg-blue-700">Simpan Data</x-primary-button>
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>