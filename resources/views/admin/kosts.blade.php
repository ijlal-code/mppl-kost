<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $title ?? __('Manajemen Seluruh Kost') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900 underline font-medium">&larr; Kembali
                ke Dashboard</a>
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
                     class="mb-4 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg shadow-sm flex items-center justify-between" role="alert">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="block sm:inline font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-900 focus:outline-none transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($kosts as $kost)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 flex flex-col justify-between group hover:shadow-md transition">
                    <div class="p-6">
                        
                        <div class="flex flex-wrap gap-2 mb-3">
                            @if($kost->is_sekitar_unsulbar)
                                <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded">Sekitar Unsulbar</span>
                            @endif
                            @if($kost->is_verified)
                                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded">Terverifikasi</span>
                            @else
                                <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded">Pending</span>
                            @endif
                        </div>

                        <h3 class="font-bold text-lg text-gray-900 mb-1 line-clamp-1">
                            {{ $kost->nama }}
                        </h3>
                        <p class="text-xs text-gray-500 mb-4">Pemilik: <strong>{{ $kost->user->name ?? 'Tidak diketahui' }}</strong></p>

                        <div class="mb-4">
                            <span class="text-xs font-semibold text-gray-600 bg-gray-100 px-2 py-1 rounded">{{ $kost->alamatKost->kota ?? '-' }} - {{ $kost->alamatKost->kecamatan ?? '-' }}</span>
                        </div>

                        <div class="text-xl font-bold text-blue-600 mb-1">
                            Rp {{ number_format($kost->harga ?? 0, 0, ',', '.') }}<span class="text-xs font-medium text-gray-500">/bulan</span>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 border-t border-gray-100 flex justify-between items-center">
                        
                        <a href="{{ route('admin.kosts.edit', $kost->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Edit Data</a>

                        <button 
                            x-data=""
                            x-on:click.prevent="$dispatch('open-modal', 'confirm-kost-deletion-{{ $kost->id }}')"
                            class="text-red-600 hover:text-red-800 font-semibold text-sm"
                        >
                            Hapus Permanen
                        </button>

                        <x-modal name="confirm-kost-deletion-{{ $kost->id }}" focusable>
                            <form method="post" action="{{ route('admin.kosts.destroy', $kost->id) }}" class="p-6">
                                @csrf
                                @method('delete')

                                <h2 class="text-lg font-bold text-gray-900">
                                    Apakah Anda yakin ingin menghapus properti "{{ $kost->nama }}"?
                                </h2>

                                <p class="mt-2 text-sm text-gray-600">
                                    Setelah dihapus, data kost ini tidak dapat dikembalikan. Pastikan Anda telah memeriksa kembali.
                                </p>

                                <div class="mt-6 flex justify-end gap-3">
                                    <x-secondary-button x-on:click="$dispatch('close')">
                                        Batal
                                    </x-secondary-button>

                                    <x-danger-button>
                                        Hapus Kost
                                    </x-danger-button>
                                </div>
                            </form>
                        </x-modal>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $kosts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>