<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin - Edit Kost</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route('admin.kosts.update', $kost->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <x-input-label value="Nama Kost" />
                        <x-text-input name="nama" type="text" class="block mt-1 w-full" :value="old('nama', $kost->nama)" required />
                    </div>
                    <div>
                        <x-input-label value="Harga per Bulan (Rp)" />
                        <x-text-input name="harga" type="number" class="block mt-1 w-full" :value="old('harga', $kost->harga)" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-input-label value="Kota / Kabupaten" />
                            <x-text-input name="kota" type="text" class="block mt-1 w-full" :value="old('kota', $kost->kota)" required />
                        </div>
                        <div>
                            <x-input-label value="Kecamatan" />
                            <x-text-input name="kecamatan" type="text" class="block mt-1 w-full" :value="old('kecamatan', $kost->kecamatan)" required />
                        </div>
                        <div>
                            <x-input-label value="Kelurahan / Desa" />
                            <x-text-input name="kelurahan" type="text" class="block mt-1 w-full" :value="old('kelurahan', $kost->kelurahan)" required />
                        </div>
                    </div>
                    <div>
                        <x-input-label value="Alamat Lengkap" />
                        <textarea name="alamat" class="w-full border-gray-300 rounded-md shadow-sm block mt-1" rows="2" required>{{ old('alamat', $kost->alamat) }}</textarea>
                    </div>
                    <div>
                        <x-input-label value="Klaim Sekitar Unsulbar" />
                        <select name="is_sekitar_unsulbar" class="w-full border-gray-300 rounded-md shadow-sm mt-1 bg-white" required>
                            <option value="0" {{ $kost->is_sekitar_unsulbar == 0 ? 'selected' : '' }}>Tidak</option>
                            <option value="1" {{ $kost->is_sekitar_unsulbar == 1 ? 'selected' : '' }}>Ya</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label value="Status Verifikasi Admin" />
                        <select name="is_verified" class="w-full border-gray-300 rounded-md shadow-sm mt-1 bg-white" required>
                            <option value="0" {{ $kost->is_verified == 0 ? 'selected' : '' }}>Pending / Tidak Valid</option>
                            <option value="1" {{ $kost->is_verified == 1 ? 'selected' : '' }}>Terverifikasi (Valid)</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label value="Nomor WhatsApp" />
                        <x-text-input name="whatsapp" type="text" class="block mt-1 w-full" :value="old('whatsapp', $kost->whatsapp)" required />
                    </div>
                    <div>
                        <x-input-label value="Fasilitas" />
                        <textarea name="fasilitas" class="w-full border-gray-300 rounded-md shadow-sm block mt-1" rows="2" required>{{ old('fasilitas', $kost->fasilitas) }}</textarea>
                    </div>
                    <div>
                        <x-input-label value="Deskripsi Kost" />
                        <textarea name="deskripsi" class="w-full border-gray-300 rounded-md shadow-sm block mt-1" rows="3" required>{{ old('deskripsi', $kost->deskripsi) }}</textarea>
                    </div>
                    <div>
                        <x-input-label value="Foto Kost" />
                        @if($kost->foto)
                            <img src="{{ asset('storage/' . $kost->foto) }}" class="w-40 h-28 object-cover rounded my-2 border">
                        @endif
                        <input type="file" name="foto" class="block mt-1 w-full text-sm text-gray-600" accept="image/*">
                    </div>
                    <div class="flex items-center gap-4 pt-4">
                        <x-primary-button class="bg-purple-600 hover:bg-purple-700">Update oleh Admin</x-primary-button>
                        <a href="{{ route('admin.kosts.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>