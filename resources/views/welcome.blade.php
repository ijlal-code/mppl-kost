<x-app-layout>
    <header class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 tracking-tight">Cari Hunian Kost Terbaik di Sekitar Kampus</h1>
            <p class="text-blue-100 text-base md:text-lg max-w-2xl mx-auto mb-8 font-medium">
                @auth
                    @if(Auth::user()->role === 'mahasiswa unsulbar')
                        <span class="bg-yellow-400 text-gray-900 text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full mr-2 shadow-sm animate-pulse">Filter Mahasiswa Aktif</span>
                        Menampilkan khusus kost terverifikasi superadmin yang berada di area sekitar Unsulbar.
                    @else
                        Menampilkan semua katalog data kost umum dan sekitar kampus.
                    @endif
                @else
                    Platform pencarian kost terpercaya bagi masyarakat umum dan mahasiswa Unsulbar.
                @endauth
            </p>

            <div class="max-w-2xl mx-auto">
                <form action="{{ url('/') }}" method="GET" class="flex gap-2 p-2 bg-white rounded-xl shadow-lg border border-gray-100">
                    <div class="flex-1 flex items-center px-2">
                        <svg class="w-5 h-5 text-gray-400 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kost, alamat, kecamatan, atau harga..." class="w-full border-0 focus:ring-0 text-gray-800 placeholder-gray-400 px-3 text-sm h-10">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-6 h-11 rounded-lg shadow transition whitespace-nowrap">Cari Sekarang</button>
                </form>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Rekomendasi Kost Terbaru</h2>
                <p class="text-sm text-gray-500 mt-1">Menampilkan total {{ $kosts->total() }} properti kost tersedia.</p>
            </div>
            @if(request('search'))
                <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 gap-1 bg-blue-50 px-3 py-1.5 rounded-lg transition">
                    Reset Pencarian
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            @endif
        </div>

        @if($kosts->isEmpty())
            <div class="bg-white rounded-xl p-12 text-center border border-gray-100 shadow-sm max-w-lg mx-auto mt-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Kost Tidak Ditemukan</h3>
                <p class="text-sm text-gray-500 mb-4">Maaf, properti belum tersedia atau belum diverifikasi oleh Superadmin untuk kategori pencarian ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($kosts as $kost)
                    <div class="bg-white rounded-xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition flex flex-col group">
                        <div class="relative aspect-[4/3] bg-gray-100 overflow-hidden">
                            @if($kost->foto)
                                <img src="{{ asset('storage/' . $kost->foto) }}" alt="{{ $kost->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 italic bg-gray-50">
                                    <span class="text-xs font-medium">Belum ada foto</span>
                                </div>
                            @endif
                            
                            <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                                @if($kost->is_sekitar_unsulbar)
                                    <span class="inline-flex items-center text-xs font-bold bg-blue-600 text-white px-2.5 py-1 rounded-md shadow-sm">Sekitar Unsulbar</span>
                                @endif
                                @if($kost->is_verified)
                                    <span class="inline-flex items-center text-xs font-bold bg-emerald-500 text-white px-2.5 py-1 rounded-md shadow-sm gap-1">✓ Terverifikasi</span>
                                @endif
                            </div>
                        </div>

                        <div class="p-4 flex flex-col flex-1">
                            <span class="text-xl font-bold text-blue-600 mb-1">Rp {{ number_format($kost->harga, 0, ',', '.') }}<span class="text-xs font-medium text-gray-500"> / bulan</span></span>
                            <h3 class="font-bold text-gray-800 text-base mb-1 line-clamp-1">{{ $kost->nama }}</h3>
                            
                            <div class="flex flex-wrap gap-1 mb-3">
                                <span class="bg-gray-100 text-gray-600 text-[10px] font-semibold px-2 py-0.5 rounded">{{ $kost->kota }}</span>
                                <span class="bg-gray-100 text-gray-600 text-[10px] font-semibold px-2 py-0.5 rounded">{{ $kost->kecamatan }}</span>
                                <span class="bg-gray-100 text-gray-600 text-[10px] font-semibold px-2 py-0.5 rounded">{{ $kost->kelurahan }}</span>
                            </div>

                            <p class="text-xs text-gray-500 mb-4 line-clamp-2 flex-1">{{ $kost->alamat }}</p>

                            <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100">
                                <a href="{{ route('kost.show', $kost->id) }}" class="inline-flex items-center justify-center h-9 text-xs font-bold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Detail</a>
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', $kost->whatsapp) }}" target="_blank" class="inline-flex items-center justify-center h-9 text-xs font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg transition">Hubungi</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $kosts->links() }}
            </div>
        @endif
    </div>

    @if(!Auth::check() || (Auth::check() && (Auth::user()->role === 'mahasiswa unsulbar' || Auth::user()->role === 'umum')))
        <section id="tentang" class="bg-white border-t border-gray-200 py-16 scroll-mt-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-4">Tentang PusatKost</h2>
                <div class="w-16 h-1 bg-blue-600 mx-auto mb-6 rounded"></div>
                <p class="text-gray-600 leading-relaxed text-base max-w-2xl mx-auto mb-8">
                    PusatKost adalah platform penyedia informasi hunian kamar kost terpercaya dan akurat di area sekitar kampus Universitas Sulawesi Barat (Unsulbar). Kami berkomitmen mempermudah mahasiswa mendapatkan kosan yang aman, dekat, dan sudah melalui verifikasi kelayakan administratif dari pihak pengelola.
                </p>
                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6 inline-flex flex-col sm:flex-row items-center gap-4 shadow-sm">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L22 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <h4 class="font-bold text-gray-900 text-sm">Hubungi Layanan Bantuan Admin</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Punya pertanyaan atau keluhan seputar sistem? Kirim surel Anda ke:</p>
                        <a href="mailto:ijlalcode@gmail.com" class="text-blue-600 font-bold text-base hover:underline mt-1 block">ijlalcode@gmail.com</a>
                    </div>
                </div>
            </div>
        </section>
    @endif
</x-app-layout>