<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Kost - {{ $kost->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center mb-8">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">PusatKost</a>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <a href="{{ route('home') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Kembali ke Pencarian</a>
        
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
           @if($kost->foto)
                <img src="{{ asset('storage/'.$kost->foto) }}" class="w-full h-64 sm:h-96 object-cover">
            @else
                <div class="w-full h-64 sm:h-96 bg-gray-200 flex items-center justify-center text-gray-500 italic text-lg">
                    Foto kost belum diunggah.
                </div>
            @endif
            
            <div class="p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $kost->nama }}</h1>
                <p class="text-2xl font-semibold text-blue-600 mb-6">Rp {{ number_format($kost->harga, 0, ',', '.') }} / bulan</p>
                
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-2">Deskripsi Kost</h3>
                    <p class="text-gray-600 whitespace-pre-line">{{ $kost->deskripsi }}</p>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-2">Fasilitas</h3>
                    <p class="text-gray-600 whitespace-pre-line">{{ $kost->fasilitas }}</p>
                </div>

                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-2">Alamat</h3>
                    <p class="text-gray-600">{{ $kost->alamat }}</p>
                </div>

                @php
                    $waNumber = preg_replace('/^0/', '62', $kost->whatsapp); 
                    $waMessage = "Halo, saya tertarik dengan kost '{$kost->nama}'. Apakah kamarnya masih tersedia?";
                @endphp
                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waMessage) }}" target="_blank" class="block w-full bg-green-500 hover:bg-green-600 text-white text-center font-bold py-3 rounded-lg text-lg transition">
                    Chat Pemilik via WhatsApp
                </a>
            </div>
        </div>
    </div>
</body>
</html>