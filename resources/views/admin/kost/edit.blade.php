<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kost: ') . $kost->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.kosts.update', $kost->id) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="nama" :value="__('Nama Kost')" />
                            <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $kost->nama)" required />
                            <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="harga" :value="__('Harga Per Bulan (Rp)')" />
                            <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" :value="old('harga', $kost->harga)" required />
                            <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="whatsapp" :value="__('No. HP / WhatsApp')" />
                            <x-text-input id="whatsapp" name="whatsapp" type="text" class="mt-1 block w-full" :value="old('whatsapp', $kost->whatsapp)" required />
                            <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <x-input-label for="kota" :value="__('Kota / Kabupaten')" />
                            <x-text-input id="kota" name="kota" type="text" class="mt-1 block w-full" :value="old('kota', $kost->kota)" required />
                            <x-input-error :messages="$errors->get('kota')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="kecamatan" :value="__('Kecamatan')" />
                            <x-text-input id="kecamatan" name="kecamatan" type="text" class="mt-1 block w-full" :value="old('kecamatan', $kost->kecamatan)" required />
                            <x-input-error :messages="$errors->get('kecamatan')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="kelurahan" :value="__('Kelurahan / Desa')" />
                            <x-text-input id="kelurahan" name="kelurahan" type="text" class="mt-1 block w-full" :value="old('kelurahan', $kost->kelurahan)" required />
                            <x-input-error :messages="$errors->get('kelurahan')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="alamat" :value="__('Alamat Jalan / Detail Lengkap')" />
                        <textarea id="alamat" name="alamat" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="2" required>{{ old('alamat', $kost->alamat) }}</textarea>
                        <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                    </div>

                    <div class="bg-blue-50 p-4 rounded-md border border-blue-200">
                        <label for="is_sekitar_unsulbar" class="block font-bold text-gray-800 text-sm">Apakah Kost berada di sekitar kampus Unsulbar?</label>
                        <p class="text-xs text-blue-700 mb-2 mt-1 italic">
                            Catatan: Jika kost berada di sekitar Unsulbar, maka pilih "Ya" untuk diverifikasi.
                        </p>
                        <select id="is_sekitar_unsulbar" name="is_sekitar_unsulbar" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required>
                            <option value="0" {{ old('is_sekitar_unsulbar', $kost->is_sekitar_unsulbar) == 0 ? 'selected' : '' }}>Tidak</option>
                            <option value="1" {{ old('is_sekitar_unsulbar', $kost->is_sekitar_unsulbar) == 1 ? 'selected' : '' }}>Ya, berada di sekitar Unsulbar</option>
                        </select>
                        <x-input-error :messages="$errors->get('is_sekitar_unsulbar')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="fasilitas" :value="__('Fasilitas')" />
                        <textarea id="fasilitas" name="fasilitas" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ old('fasilitas', $kost->fasilitas) }}</textarea>
                    </div>

                    <div>
                        <x-input-label for="deskripsi" :value="__('Deskripsi Tambahan')" />
                        <textarea id="deskripsi" name="deskripsi" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4">{{ old('deskripsi', $kost->deskripsi) }}</textarea>
                    </div>

                    <div class="border-t border-gray-200 pt-6 mt-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Pengaturan Foto Kost</h3>
                        
                        <div class="flex flex-col md:flex-row gap-6">
                            <div class="md:w-1/3">
                                <p class="text-sm font-medium text-gray-700 mb-2">Foto Saat Ini:</p>
                                @if($kost->foto)
                                    <img src="{{ asset('storage/'.$kost->foto) }}" alt="Foto Kost Lama" class="w-full max-h-48 object-cover rounded-lg shadow-sm border border-gray-200">
                                @else
                                    <div class="w-full h-32 bg-gray-100 flex items-center justify-center border border-dashed border-gray-300 rounded-lg text-gray-400 italic text-sm">
                                        Belum ada foto kost
                                    </div>
                                @endif
                            </div>

                            <div class="md:w-2/3">
                                <x-input-label for="foto" :value="__('Upload Foto Baru (Ganti Foto)')" />
                                <input type="file" id="foto" name="foto" accept="image/*" class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-200 rounded-md focus:ring-blue-500">
                                <p class="text-xs text-gray-500 mt-2 italic">*Biarkan form ini kosong jika Anda tidak ingin mengubah foto kost saat ini.</p>
                                <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4 border-t">
                        <x-primary-button class="bg-blue-600 hover:bg-blue-700">{{ __('Simpan Perubahan Kost') }}</x-primary-button>
                        <a href="{{ url()->previous() }}" class="text-sm text-gray-600 font-medium hover:text-gray-900 transition">
                            {{ __('Batal') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>