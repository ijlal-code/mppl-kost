<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Kost Saya') }}
            </h2>
            <a href="{{ route('kost.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-semibold">+ Tambah Kost</a>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table id="kostTable" class="display w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 border-b">Nama Kost</th>
                                <th class="p-3 border-b">Harga</th>
                                <th class="p-3 border-b">Deskripsi</th>
                                <th class="p-3 border-b">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kosts as $k)
                                <tr>
                                    <td class="p-3 border-b">{{ $k->nama }}</td>
                                    <td class="p-3 border-b">Rp {{ number_format($k->harga, 0, ',', '.') }}</td>
                                    <td class="p-3 border-b">{{ \Illuminate\Support\Str::limit($k->deskripsi, 50) }}</td>
                                    <td class="p-3 border-b flex gap-2">
                                        <a href="{{ route('kost.edit', $k->id) }}" class="bg-yellow-400 text-white px-3 py-1 rounded text-sm">Edit</a>
                                        <form action="{{ route('kost.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables dengan terjemahan bahasa Indonesia
            $('#kostTable').DataTable({
                "language": {
                    "search": "Cari Kost:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                    "infoEmpty": "Tidak ada data yang tersedia",
                    "zeroRecords": "Tidak ditemukan data yang sesuai dengan pencarian",
                    "paginate": {
                        "first": "Awal",
                        "last": "Akhir",
                        "next": "Lanjut",
                        "previous": "Kembali"
                    }
                }
            });
        });
    </script>
</x-app-layout>