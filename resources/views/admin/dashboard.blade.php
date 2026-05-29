<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel Manajemen Superadmin</h2>
            <span class="bg-purple-100 text-purple-800 text-xs font-bold px-3 py-1 rounded-full border border-purple-200">Akses Superadmin Aktif</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI AUTO-HIDE ALPINE.JS --}}
            @if(session('success'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-transition.opacity.duration.500ms
                     x-init="setTimeout(() => show = false, 3000)"
                     class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-900 focus:outline-none transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Total Pengajuan</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ \App\Models\Kost::count() }}</h3>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Klaim Unsulbar</p>
                    <h3 class="text-3xl font-bold text-amber-600">{{ \App\Models\Kost::where('is_sekitar_unsulbar', 1)->count() }}</h3>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Terverifikasi</p>
                    <h3 class="text-3xl font-bold text-emerald-600">{{ \App\Models\Kost::where('is_verified', 1)->count() }}</h3>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Total Pengguna</p>
                    <h3 class="text-3xl font-bold text-blue-600">{{ \App\Models\User::count() }}</h3>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 mb-10">
                <div class="p-4 sm:p-6 border-b border-gray-100 bg-gray-50 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Daftar Verifikasi Kost</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Persetujuan verifikasi agar kost dapat ditemukan oleh Mahasiswa Unsulbar.</p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full lg:w-auto">
                        <a href="{{ route('admin.kosts.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 whitespace-nowrap">Lihat Semua Kost &rarr;</a>
                        
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2 w-full lg:w-auto">
                            @if(request('user_page')) <input type="hidden" name="user_page" value="{{ request('user_page') }}"> @endif
                            @if(request('role')) <input type="hidden" name="role" value="{{ request('role') }}"> @endif
                            @if(request('search_user')) <input type="hidden" name="search_user" value="{{ request('search_user') }}"> @endif

                            <input type="text" name="search_kost" value="{{ request('search_kost') }}" placeholder="Cari nama / kota kost..." class="w-full lg:w-64 border-gray-300 rounded-md shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 py-1.5 px-3">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-md text-sm font-semibold transition shadow-sm whitespace-nowrap">Cari</button>
                            
                            @if(request('search_kost'))
                                <a href="{{ route('admin.dashboard') }}" class="text-xs text-red-500 hover:underline whitespace-nowrap font-medium">Reset</a>
                            @endif
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 text-xs font-semibold uppercase tracking-wider border-b border-gray-200">
                                <th class="py-3.5 px-6">Nama Kost & Pemilik</th>
                                <th class="py-3.5 px-6">Harga / Bulan</th>
                                <th class="py-3.5 px-6">Wilayah</th>
                                <th class="py-3.5 px-6 text-center">Klaim Unsulbar</th>
                                <th class="py-3.5 px-6 text-center">Status</th>
                                <th class="py-3.5 px-6 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                            @forelse($allKosts as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-6">
                                        <div class="font-bold text-gray-900">{{ $item->nama }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Pemilik: 
                                            @if($item->user)
                                                <a href="{{ route('admin.user.kosts', $item->user->id) }}" class="text-blue-600 hover:underline hover:text-blue-800 font-semibold" title="Lihat semua kost milik user ini">
                                                    {{ $item->user->name }}
                                                </a>
                                            @else
                                                <span class="italic text-gray-400">N/A</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-blue-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6">
                                        <div class="text-xs font-medium text-gray-800">{{ $item->alamatKost->kota ?? '-' }}, Kec. {{ $item->alamatKost->kecamatan ?? '-' }}</div>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="inline-flex px-2 py-1 text-[11px] font-bold {{ $item->is_sekitar_unsulbar ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400' }} rounded">
                                            {{ $item->is_sekitar_unsulbar ? 'Ya' : 'Tidak' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        @if($item->is_sekitar_unsulbar)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold {{ $item->is_verified ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} rounded-full">
                                                {{ $item->is_verified ? '✓ Terverifikasi' : 'Pending' }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold bg-gray-100 text-gray-600 rounded-full">
                                                Umum
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-2">
                                            @if($item->is_sekitar_unsulbar)
                                                
                                                {{-- Form Verifikasi / Batalkan --}}
                                                <form action="{{ route('admin.kost.toggle-verify', $item->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    @if($item->is_verified)
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200 rounded-lg hover:bg-amber-100 transition shadow-sm">Batalkan</button>
                                                    @else
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-bold bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition shadow-sm">Verifikasi</button>
                                                    @endif
                                                </form>

                                                {{-- MODAL TOLAK VERIFIKASI --}}
                                                @if(!$item->is_verified)
                                                    <div x-data class="inline-block">
                                                        <button x-on:click.prevent="$dispatch('open-modal', 'confirm-reject-{{ $item->id }}')" class="inline-flex items-center px-3 py-1.5 text-xs font-bold bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-100 transition shadow-sm">
                                                            Tolak
                                                        </button>

                                                        <x-modal name="confirm-reject-{{ $item->id }}" focusable>
                                                            <div class="p-6 text-left whitespace-normal">
                                                                <h2 class="text-lg font-bold text-gray-900">
                                                                    Tolak Klaim Sekitar Unsulbar?
                                                                </h2>
                                                                <p class="mt-2 text-sm text-gray-600">
                                                                    Apakah Anda yakin ingin menolak klaim properti <strong>"{{ $item->nama }}"</strong>? Kost ini akan diturunkan statusnya menjadi Kost Umum secara permanen.
                                                                </p>

                                                                <div class="mt-6 flex justify-end gap-3">
                                                                    <x-secondary-button x-on:click="$dispatch('close')">
                                                                        {{ __('Batal') }}
                                                                    </x-secondary-button>

                                                                    <form method="POST" action="{{ route('admin.kost.reject-verify', $item->id) }}" class="inline">
                                                                        @csrf
                                                                        @method('PATCH')
                                                                        <x-danger-button>
                                                                            {{ __('Ya, Tolak Klaim') }}
                                                                        </x-danger-button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </x-modal>
                                                    </div>
                                                @endif
                                                
                                            @else
                                                <span class="text-xs font-medium text-gray-400 italic">Kost Umum (Tidak Perlu Verifikasi)</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-500 italic">Data kost tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-100 bg-white">
                    {{ $allKosts->links() }}
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="p-4 sm:p-6 border-b border-gray-100 bg-gray-50 flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Manajemen Pengguna (User)</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Kelola data akun beserta peran (role) dalam sistem.</p>
                    </div>
                    
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col sm:flex-row items-start sm:items-center gap-3 w-full xl:w-auto">
                        @if(request('kost_page')) <input type="hidden" name="kost_page" value="{{ request('kost_page') }}"> @endif
                        @if(request('search_kost')) <input type="hidden" name="search_kost" value="{{ request('search_kost') }}"> @endif

                        <select name="role" onchange="this.form.submit()" class="w-full sm:w-auto border-gray-300 rounded-md shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 py-1.5 pr-8">
                            <option value="">Semua Role</option>
                            <option value="pemilik kost" {{ request('role') == 'pemilik kost' ? 'selected' : '' }}>Pemilik Kost</option>
                            <option value="mahasiswa unsulbar" {{ request('role') == 'mahasiswa unsulbar' ? 'selected' : '' }}>Mahasiswa Unsulbar</option>
                            <option value="umum" {{ request('role') == 'umum' ? 'selected' : '' }}>Umum</option>
                        </select>
                        
                        <div class="flex w-full sm:w-auto gap-2">
                            <input type="text" name="search_user" value="{{ request('search_user') }}" placeholder="Cari nama/email..." class="w-full sm:w-48 border-gray-300 rounded-md shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 py-1.5 px-3">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-md text-sm font-semibold transition shadow-sm">Cari</button>
                        </div>
                        
                        @if(request('role') || request('search_user'))
                            <a href="{{ route('admin.dashboard') }}" class="text-xs text-red-500 hover:underline font-medium mt-1 sm:mt-0 whitespace-nowrap">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 text-xs font-semibold uppercase tracking-wider border-b border-gray-200">
                                <th class="py-3.5 px-6">Nama Pengguna</th>
                                <th class="py-3.5 px-6">Email</th>
                                <th class="py-3.5 px-6">Role</th>
                                <th class="py-3.5 px-6 text-center">Jumlah Kost</th>
                                <th class="py-3.5 px-6 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-6 font-medium text-gray-900">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600 hover:underline hover:text-blue-800 font-bold">
                                            {{ $user->name }}
                                        </a>
                                    </td>
                                    <td class="py-4 px-6">{{ $user->email }}</td>
                                    <td class="py-4 px-6 uppercase text-xs font-bold">{{ str_replace('_', ' ', $user->role) }}</td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        @if($user->role === 'pemilik kost')
                                            <a href="{{ route('admin.user.kosts', $user->id) }}" class="text-blue-600 hover:underline font-bold bg-blue-50 px-2 py-1 rounded border border-blue-100">{{ $user->kosts_count ?? 0 }} Data</a>
                                        @else
                                            <span class="text-gray-400 font-medium">-</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 text-right">
                                        {{-- MODAL HAPUS AKUN --}}
                                        <div x-data class="inline-block">
                                            <button x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-user-{{ $user->id }}')" class="text-red-600 hover:text-red-900 font-semibold text-sm">
                                                Hapus Akun
                                            </button>

                                            <x-modal name="confirm-delete-user-{{ $user->id }}" focusable>
                                                <div class="p-6 text-left whitespace-normal">
                                                    <h2 class="text-lg font-bold text-gray-900">
                                                        Hapus Akun "{{ $user->name }}"?
                                                    </h2>
                                                    <p class="mt-2 text-sm text-gray-600">
                                                        Apakah Anda yakin ingin menghapus user ini beserta <strong>seluruh datanya (termasuk properti kost)</strong>? Tindakan ini tidak dapat dibatalkan.
                                                    </p>

                                                    <div class="mt-6 flex justify-end gap-3">
                                                        <x-secondary-button x-on:click="$dispatch('close')">
                                                            {{ __('Batal') }}
                                                        </x-secondary-button>

                                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <x-danger-button>
                                                                {{ __('Ya, Hapus Permanen') }}
                                                            </x-danger-button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </x-modal>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-500 italic">Data pengguna tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-100 bg-white">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>