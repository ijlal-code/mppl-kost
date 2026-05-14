<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Kost</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 min-h-screen">
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <div class="text-2xl font-bold text-blue-600">InfoKost</div>
        <div>
            @auth
                <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-blue-600 font-semibold">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-semibold mr-4">Log in</a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">Register</a>
            @endauth
        </div>
    </nav>

    <header class="bg-blue-600 text-white text-center py-16 px-4">
        <h1 class="text-4xl font-bold mb-4">Cari Kost Nyaman & Aman</h1>
        <p class="text-lg mb-8">Temukan informasi kost terbaik di sekitar Anda dengan mudah.</p>
        
        <form action="{{ route('home') }}" method="GET" class="max-w-2xl mx-auto flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, alamat, atau harga..." class="w-full px-4 py-3 rounded-md text-gray-800 focus:outline-none">
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-md font-bold transition">Cari</button>
            
            @if(request('search'))
                <a href="{{ route('home') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-md font-bold transition flex items-center justify-center">
                    Reset
                </a>
            @endif
        </form>
    </header>

    <main class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($kosts as $k)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    <img src="{{ $k->foto ? asset('storage/'.$k->foto) : 'https://via.placeholder.com/400x250?text=No+Image' }}" alt="Foto Kost" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $k->nama }}</h2>
                        <p class="text-blue-600 font-bold text-lg mb-2">Rp {{ number_format($k->harga, 0, ',', '.') }} / bulan</p>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2"><span class="font-semibold">Lokasi:</span> {{ $k->alamat }}</p>
                        <a href="{{ route('kost.show.public', $k->id) }}" class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 rounded-md transition border border-gray-300">Lihat Detail</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-10">Kost tidak ditemukan.</div>
            @endforelse
        </div>
        <div class="mt-8">
            {{ $kosts->withQueryString()->links() }}
        </div>
    </main>
</body>
</html>