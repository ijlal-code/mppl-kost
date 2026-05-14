<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $title ?? __('Manajemen Seluruh Kost') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900 underline">&larr; Kembali
                ke Dashboard</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($kosts as $kost)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col justify-between">
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-gray-900 mb-2">
                            {{ $kost->nama }}
                        </h3>
                        <p class="text-sm text-gray-500 mb-4">Pemilik:
                            <strong>{{ $kost->user->name ?? 'Tidak diketahui' }}</strong></p>

                        <p class="text-gray-700 text-sm mb-4 line-clamp-3">
                            {{ $kost->deskripsi ?? 'Tidak ada deskripsi' }}
                        </p>

                        <div class="text-sm text-gray-600 mb-1">
                            Harga: Rp {{ number_format($kost->harga ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 border-t flex justify-between items-center">
                        
                        <a href="{{ route('admin.kosts.edit', $kost->id) }}"
                            class="text-blue-600 hover:text-blue-900 font-semibold text-sm">Edit Data</a>

                        <form action="{{ route('admin.kosts.destroy', $kost->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus kost ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-600 hover:text-red-900 font-semibold text-sm">Hapus</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $kosts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>