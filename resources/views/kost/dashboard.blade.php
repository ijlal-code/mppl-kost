<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Kost Saya') }}
            </h2>
            <a href="{{ route('kost.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition text-sm font-semibold">+ Tambah Kost</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI AUTO-HIDE ALPINE.JS --}}
            @if (session('success'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-transition.opacity.duration.500ms
                     x-init="setTimeout(() => show = false, 3000)"
                     class="bg-emerald-50 text-emerald-800 p-4 rounded-lg mb-6 border border-emerald-200 shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-900 focus:outline-none transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-0 sm:p-0 text-gray-900 overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse min-w-max">
                        <thead>
                            <tr class="bg-gray-50 text-gray-700 border-b border-gray-200 text-sm">
                                <th class="p-4 font-semibold">Informasi Kost</th>
                                <th class="p-4 font-semibold">Harga / Bulan</th>
                                <th class="p-4 font-semibold">Lokasi Wilayah</th>
                                <th class="p-4 font-semibold text-center">Status Verifikasi</th>
                                <th class="p-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($kosts as $k)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="p-4 align-middle">
                                        <div class="font-bold text-gray-900 text-base">{{ $k->nama }}</div>
                                        <div class="text-xs text-gray-500 mt-1 max-w-xs line-clamp-1">{{ \Illuminate\Support\Str::limit($k->deskripsi, 60) }}</div>
                                    </td>
                                    <td class="p-4 align-middle whitespace-nowrap font-bold text-blue-600">
                                        Rp {{ number_format($k->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="p-4 align-middle">
                                        <div class="text-sm font-medium text-gray-800">{{ $k->kota }}, Kec. {{ $k->kecamatan }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">Kel. {{ $k->kelurahan }}</div>
                                    </td>
                                    <td class="p-4 align-middle text-center">
                                        @if($k->is_sekitar_unsulbar)
                                            @if($k->is_verified)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold bg-emerald-100 text-emerald-800 rounded-full shadow-sm">
                                                    ✓ Terverifikasi Admin
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold bg-amber-100 text-amber-800 rounded-full shadow-sm">
                                                    ● Menunggu Verifikasi
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold bg-gray-100 text-gray-600 rounded-full shadow-sm">
                                                Kost Umum
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4 align-middle">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('kost.edit', $k->id) }}" class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm transition">Edit Data</a>
                                            
                                            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-deletion-{{ $k->id }}')" class="bg-red-50 hover:bg-red-100 border border-red-200 text-red-600 px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm transition">
                                                Hapus
                                            </button>

                                            <x-modal name="confirm-deletion-{{ $k->id }}" focusable>
                                                <div class="p-6 text-left whitespace-normal">
                                                    <h2 class="text-lg font-bold text-gray-900">
                                                        Yakin ingin menghapus kost "{{ $k->nama }}"?
                                                    </h2>
                                                    <p class="mt-2 text-sm text-gray-600">
                                                        Setelah data kost dihapus, informasi beserta fotonya akan terhapus secara permanen dari sistem dan tidak dapat dikembalikan.
                                                    </p>

                                                    <div class="mt-6 flex justify-end gap-3">
                                                        <x-secondary-button x-on:click="$dispatch('close')">
                                                            {{ __('Batal') }}
                                                        </x-secondary-button>

                                                        <form method="POST" action="{{ route('kost.destroy', $k->id) }}">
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
                                    <td colspan="5" class="p-10 text-center text-gray-500 italic bg-gray-50">
                                        Anda belum memiliki data properti kost. Silakan tekan tombol "+ Tambah Kost" di pojok kanan atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>