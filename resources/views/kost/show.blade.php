<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail - {{ $kost->nama }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-900">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-xl font-bold text-blue-600 tracking-tight">Unsulbar<span class="text-gray-800">Kost</span></a>
                </div>
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-sm font-semibold text-gray-600 hover:text-blue-600 transition">← Kembali ke Pencarian</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-8 p-6 md:p-8">
            
            <div>
                <div class="relative rounded-xl overflow-hidden bg-gray-100 aspect-[4/3] border border-gray-200">
                    @if($kost->foto)
                        <img src="{{ asset('storage/' . $kost->foto) }}" alt="{{ $kost->nama }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 italic">
                            <svg class="w-12 h-12 mb-2 stroke-current" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H4a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>Foto Properti Belum Tersedia</span>
                        </div>
                    @endif

                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if($kost->is_sekitar_unsulbar)
                            <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-md shadow-sm">Kawasan Sekitar Unsulbar</span>
                        @endif
                        @if($kost->is_verified)
                            <span class="bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-md shadow-sm">✓ Terverifikasi Kampus</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-blue-50 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-md">Kamar Kost</span>
                        <span class="text-sm text-gray-500 font-medium">Pemilik: {{ $kost->user->name ?? 'Anonim' }}</span>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight mb-2">{{ $kost->nama }}</h1>
                    <div class="text-2xl font-extrabold text-blue-600 mb-6">Rp {{ number_format($kost->harga, 0, ',', '.') }}<span class="text-xs font-medium text-gray-400"> / bulan</span></div>

                    <div class="mb-6 bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Informasi Wilayah</h3>
                        <div class="grid grid-cols-3 gap-2 text-xs font-semibold text-gray-700 mb-2">
                            <div>Kota: <span class="font-normal text-gray-600 block mt-0.5">{{ $kost->kota }}</span></div>
                            <div>Kecamatan: <span class="font-normal text-gray-600 block mt-0.5">{{ $kost->kecamatan }}</span></div>
                            <div>Kelurahan: <span class="font-normal text-gray-600 block mt-0.5">{{ $kost->kelurahan }}</span></div>
                        </div>
                        <div class="text-xs text-gray-600 border-t border-gray-200 pt-2 mt-2">
                            <span class="font-bold text-gray-700">Alamat Lengkap:</span> {{ $kost->alamat }}
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Fasilitas Tersedia</h3>
                        <p class="text-sm text-gray-700 leading-relaxed bg-white border border-gray-100 p-3 rounded-lg shadow-inner">{{ $kost->fasilitas }}</p>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Deskripsi Detail</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $kost->deskripsi }}</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $kost->whatsapp) }}" target="_blank" class="w-full inline-flex items-center justify-center h-12 text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-xl shadow-md hover:shadow-lg transition gap-2">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397 0 11.93 0c3.166.001 6.141 1.233 8.377 3.469 2.235 2.237 3.465 5.212 3.464 8.379-.003 6.541-5.34 11.89-11.873 11.89-2.007-.001-3.982-.51-5.816-1.488L0 24zm6.59-4.846c1.785 1.058 3.556 1.615 5.331 1.616 5.433 0 9.85-4.379 9.853-9.764.001-2.61-1.015-5.064-2.862-6.915C17.066 2.24 14.61 1.224 12 1.224c-5.434 0-9.853 4.38-9.856 9.765-.001 1.889.518 3.73 1.502 5.395l-1.011 3.693 3.791-1.012z"/></svg>
                        Hubungi Pemilik Via WhatsApp
                    </a>
                </div>

            </div>
        </div>
    </main>
</body>
</html>