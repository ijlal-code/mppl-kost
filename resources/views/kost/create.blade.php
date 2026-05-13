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
                        <label class="block text-gray-700">Nama Kost</label>
                        <input type="text" name="nama" required class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Harga (Per Bulan)</label>
                        <input type="number" name="harga" required class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Deskripsi Kost</label>
                        <textarea name="deskripsi" required rows="4" class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Fasilitas</label>
                        <textarea name="fasilitas" required rows="3" class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Alamat Lengkap</label>
                        <textarea name="alamat" required rows="3" class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Nomor WhatsApp Pemilik (Cth: 08123456789)</label>
                        <input type="text" name="whatsapp" required class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700">Foto Kost</label>
                        <input type="file" name="foto" accept="image/*"  class="w-full">
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow">Simpan Data</button>
                    <a href="{{ route('dashboard') }}" class="ml-2 text-gray-600">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>