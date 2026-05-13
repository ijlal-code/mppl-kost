<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Kost Saya') }}
            </h2>
            <a href="{{ route('kost.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-semibold">+ Tambah Kost</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 border-b">Nama Kost</th>
                                <th class="p-3 border-b">Harga</th>
                                <th class="p-3 border-b">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kosts as $k)
                                <tr>
                                    <td class="p-3 border-b">{{ $k->nama }}</td>
                                    <td class="p-3 border-b">Rp {{ number_format($k->harga, 0, ',', '.') }}</td>
                                    <td class="p-3 border-b flex gap-2">
                                        <a href="{{ route('kost.edit', $k->id) }}" class="bg-yellow-400 text-white px-3 py-1 rounded text-sm">Edit</a>
                                        <form action="{{ route('kost.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="p-3 text-center text-gray-500">Belum ada data kost.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $kosts->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>