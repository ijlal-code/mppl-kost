<?php

namespace Database\Seeders;

use App\Models\Kost;
use App\Models\User;
use Illuminate\Database\Seeder;

class KostSeeder extends Seeder
{
    public function run(): void
    {
        $pemilik = User::where('role', 'pemilik kost')->first();

        if (!$pemilik) {
            $pemilik = User::create([
                'name' => 'Pemilik Demo',
                'email' => 'pemilik@demo.com',
                'password' => bcrypt('password'),
                'role' => 'pemilik kost',
            ]);
        }

        $kost1 = Kost::create([
            'user_id' => $pemilik->id,
            'nama' => 'Kost Mawar',
            'harga' => 500000,
            'deskripsi' => 'Kost bersih dan nyaman untuk mahasiswa.',
            'fasilitas' => 'Kasur, Lemari, Kipas Angin, Kamar Mandi Luar',
            'is_sekitar_unsulbar' => true,
            'is_verified' => true,
            'whatsapp' => '081234567890',
        ]);
        // Insert relasi
        $kost1->alamatKost()->create([
            'kota' => 'Majene',
            'kecamatan' => 'Banggae',
            'kelurahan' => 'Baurung',
            'alamat' => 'Jl. Pendidikan No. 12',
        ]);

        $kost2 = Kost::create([
            'user_id' => $pemilik->id,
            'nama' => 'Kost Melati',
            'harga' => 750000,
            'deskripsi' => 'Fasilitas lengkap dekat dengan jalan raya.',
            'fasilitas' => 'Kasur, Lemari, AC, Kamar Mandi Dalam, Wi-Fi',
            'is_sekitar_unsulbar' => false,
            'is_verified' => true,
            'whatsapp' => '089876543210',
        ]);
        // Insert relasi
        $kost2->alamatKost()->create([
            'kota' => 'Majene',
            'kecamatan' => 'Banggae Timur',
            'kelurahan' => 'Lembang',
            'alamat' => 'Jl. Poros Majene-Mamuju Km 5',
        ]);
    }
}