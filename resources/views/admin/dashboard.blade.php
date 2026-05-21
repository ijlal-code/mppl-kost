<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel Manajemen Superadmin</h2>
            <span class="bg-purple-100 text-purple-800 text-xs font-bold px-3 py-1 rounded-full border border-purple-200">Akses Superadmin Aktif</span>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    
    <style>
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db; border-radius: 0.375rem; padding: 0.25rem 1.5rem 0.25rem 0.5rem; margin: 0 0.5rem;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d5db; border-radius: 0.375rem; padding: 0.25rem 0.75rem; margin-left: 0.5rem;
        }
        .dataTables_wrapper { padding: 1.5rem; }
        .dataTables_info, .dataTables_paginate { margin-top: 1rem; font-size: 0.875rem; }
        table.dataTable tbody tr:hover { background-color: #f9fafb; }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg flex items-center gap-2 shadow-sm">
                    <span class="font-medium text-sm">{{ session('success') }}</span>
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
                <div class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Daftar Verifikasi Kost</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Lakukan persetujuan verifikasi agar kost dapat ditemukan oleh Mahasiswa Unsulbar.</p>
                    </div>
                    <a href="{{ route('admin.kosts.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Lihat Semua Kost &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table id="kostTable" class="w-full text-left border-collapse display">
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
                            @foreach($allKosts as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-6">
                                        <div class="font-bold text-gray-900">{{ $item->nama }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Pemilik: 
                                            @if($item->user)
                                                <a href="{{ route('admin.users.edit', $item->user->id) }}" class="text-blue-600 hover:underline hover:text-blue-800 font-semibold">
                                                    {{ $item->user->name }}
                                                </a>
                                            @else
                                                <span class="italic text-gray-400">N/A</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-blue-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6">
                                        <div class="text-xs font-medium text-gray-800">{{ $item->kota }}, Kec. {{ $item->kecamatan }}</div>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="inline-flex px-2 py-1 text-[11px] font-bold {{ $item->is_sekitar_unsulbar ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400' }} rounded">
                                            {{ $item->is_sekitar_unsulbar ? 'Ya' : 'Tidak' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold {{ $item->is_verified ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} rounded-full">
                                            {{ $item->is_verified ? '✓ Terverifikasi' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <form action="{{ route('admin.kost.toggle-verify', $item->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            @if($item->is_verified)
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-bold bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-100 transition shadow-sm">Batalkan</button>
                                            @else
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-bold bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition shadow-sm">Verifikasi</button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="p-6 border-b border-gray-100 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Manajemen Pengguna (User)</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Kelola data akun berdasarkan peran (role) secara real-time.</p>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <label for="roleFilter" class="text-sm font-medium text-gray-700">Tampilkan:</label>
                        <select id="roleFilter" class="border-gray-300 rounded-md shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500 py-1.5 pl-3 pr-8">
                            <option value="pemilik kost">Pemilik Kost</option>
                            <option value="mahasiswa unsulbar">Mahasiswa Unsulbar</option>
                            <option value="umum">Umum</option>
                            <option value="">Semua Data</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table id="usersTable" class="w-full text-left border-collapse display">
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
                            @foreach($users as $user)
                                <tr class="transition">
                                    <td class="py-4 px-6 font-medium text-gray-900">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600 hover:underline hover:text-blue-800 font-bold">
                                            {{ $user->name }}
                                        </a>
                                    </td>
                                    <td class="py-4 px-6">{{ $user->email }}</td>
                                    <td class="py-4 px-6 uppercase text-xs font-bold">{{ str_replace('_', ' ', $user->role) }}</td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        @if($user->role == 'pemilik_kost')
                                            <a href="{{ route('admin.user.kosts', $user->id) }}" class="text-blue-600 hover:underline font-bold">{{ $user->kosts_count ?? 0 }} Kost</a>
                                        @else
                                            <span class="text-gray-400 font-medium">-</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-6 text-right">
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini beserta seluruh datanya?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-semibold text-sm">Hapus Akun</button>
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

            // 1. Inisialisasi DataTables untuk tabel VERIFIKASI KOST
            $('#kostTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                },
                "pageLength": 10, // Menentukan limit 10 per halaman
                "lengthMenu": [5, 10, 25, 50],
                "columnDefs": [
                    { "orderable": false, "targets": 5 } // Menonaktifkan sorting pada kolom index 5 (Tindakan)
                ]
            });

            // 2. Inisialisasi DataTables untuk tabel PENGGUNA
            var userTable = $('#usersTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" 
                },
                "pageLength": 10, // Menentukan limit 10 per halaman
                "lengthMenu": [5, 10, 25, 50],
                "columnDefs": [
                    { "orderable": false, "targets": 4 } 
                ]
            });

            // Event saat Filter Role diganti
            $('#roleFilter').on('change', function() {
                var role = $(this).val();
                
                if(role) {
                    userTable.column(2).search('^' + role + '$', true, false).draw();
                } else {
                    userTable.column(2).search('').draw();
                }

                if (role === 'pemilik kost' || role === '') {
                    userTable.column(3).visible(true);
                } else {
                    userTable.column(3).visible(false); 
                }
            });

            // Jalankan filter pertama kali saat halaman direload
            $('#roleFilter').trigger('change');
        });
    </script>
</x-app-layout>