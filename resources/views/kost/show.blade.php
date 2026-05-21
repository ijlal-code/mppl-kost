<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl overflow-hidden border p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <div class="relative rounded-xl overflow-hidden bg-gray-100 aspect-[4/3] border">
                        @if($kost->foto)
                            <img src="{{ asset('storage/' . $kost->foto) }}" alt="{{ $kost->nama }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 italic">Foto Tidak Tersada</div>
                        @endif
                    </div>
                </div>
                <div class="flex flex-col justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 tracking-tight mb-2">{{ $kost->nama }}</h1>
                        <div class="text-2xl font-extrabold text-blue-600 mb-4">Rp {{ number_format($kost->harga, 0, ',', '.') }} <span class="text-xs font-normal text-gray-400">/ bulan</span></div>
                        
                        <div class="mb-4 bg-gray-50 p-4 rounded-lg text-sm space-y-1 text-gray-600">
                            <div><strong>Kota:</strong> {{ $kost->kota }}</div>
                            <div><strong>Kecamatan:</strong> {{ $kost->kecamatan }}</div>
                            <div><strong>Kelurahan:</strong> {{ $kost->kelurahan }}</div>
                            <div class="pt-1 border-t mt-1"><strong>Alamat Lengkap:</strong> {{ $kost->alamat }}</div>
                        </div>

                        <div class="mb-4">
                            <h4 class="font-bold text-gray-800 text-sm mb-1">Fasilitas Tersedia:</h4>
                            <p class="text-sm text-gray-600">{{ $kost->fasilitas }}</p>
                        </div>
                        <div class="mb-4">
                            <h4 class="font-bold text-gray-800 text-sm mb-1">Deskripsi Tambahan:</h4>
                            <p class="text-sm text-gray-600">{{ $kost->deskripsi }}</p>
                        </div>
                    </div>
                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $kost->whatsapp) }}" target="_blank" class="w-full text-center bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 rounded-lg shadow transition">Hubungi Pemilik via WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>