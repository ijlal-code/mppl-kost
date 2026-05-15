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
            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6 text-gray-900 overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse border border-gray-200 rounded-lg overflow-hidden min-w-max">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="p-3 border-b border-gray-200 font-semibold">Nama Kost</th>
                                <th class="p-3 border-b border-gray-200 font-semibold">Harga</th>
                                <th class="p-3 border-b border-gray-200 font-semibold">Deskripsi</th>
                                <th class="p-3 border-b border-gray-200 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kosts as $k)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="p-3 border-b border-gray-200 align-middle">{{ $k->nama }}</td>
                                    <td class="p-3 border-b border-gray-200 align-middle whitespace-nowrap">Rp {{ number_format($k->harga, 0, ',', '.') }}</td>
                                    <td class="p-3 border-b border-gray-200 align-middle text-gray-600">{{ \Illuminate\Support\Str::limit($k->deskripsi, 50) }}</td>
                                    <td class="p-3 border-b border-gray-200 align-middle">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('kost.edit', $k->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1.5 rounded text-sm transition">Edit</a>
                                            
                                            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-deletion-{{ $k->id }}')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded text-sm transition">
                                                Hapus
                                            </button>

                                            <x-modal name="confirm-deletion-{{ $k->id }}" focusable>
                                                <div class="p-6 text-left whitespace-normal">
                                                    <h2 class="text-lg font-medium text-gray-900">
                                                        Yakin ingin menghapus kost "{{ $k->nama }}"?
                                                    </h2>
                                                    <p class="mt-1 text-sm text-gray-600">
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
                                                                {{ __('Ya, Hapus') }}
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
                                    <td colspan="4" class="p-6 text-center text-gray-500 italic border-b border-gray-200">
                                        Anda belum memiliki data kost. Silakan tambah kost baru.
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