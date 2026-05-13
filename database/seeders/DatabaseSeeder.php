<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kost;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Menggunakan library Faker dengan pengaturan bahasa Indonesia
        $faker = Faker::create('id_ID'); 

        // 1. Buat satu User spesifik agar Anda gampang untuk mencoba Login & Test CRUD
        $testUser = User::factory()->create([
            'name' => 'Akun Testing',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Buat 5 User acak (dummy) tambahan menggunakan Factory bawaan Laravel
        $users = User::factory(5)->create();
        
        // Gabungkan user spesifik ke dalam list users agar dia juga punya data kost acak
        $users->push($testUser); 

        // Kumpulan fasilitas umum untuk diacak
        $listFasilitas = [
            'AC', 'Kipas Angin', 'WiFi Cepat', 'Kamar Mandi Dalam', 'Kamar Mandi Luar', 
            'Kasur Springbed', 'Lemari Pakaian', 'Meja Belajar', 'Parkir Motor Luas', 
            'Parkir Mobil', 'Dapur Bersama', 'Kulkas Bersama', 'CCTV 24 Jam', 'Akses Kunci 24 Jam'
        ];

        // 3. Looping pembuatan Kost untuk masing-masing User
        foreach ($users as $user) {
            // Setiap user akan membuat 3 sampai 6 data Kost secara acak
            $jumlahKost = rand(3, 6);

            for ($i = 0; $i < $jumlahKost; $i++) {
                // Mengambil 4-7 fasilitas acak dari array, lalu digabung menjadi string dengan baris baru
                $fasilitasRandom = $faker->randomElements($listFasilitas, rand(4, 7));
                $fasilitasString = "- " . implode("\n- ", $fasilitasRandom);

                Kost::create([
                    'user_id' => $user->id,
                    // Format nama kost: "Kost (Nama Acak) (Akhiran Kota)"
                    'nama' => 'Kost ' . $faker->firstName() . ' ' . $faker->citySuffix(),
                    // Format harga kelipatan 50.000 (antara 400.000 hingga 2.500.000)
                    'harga' => $faker->numberBetween(8, 50) * 50000, 
                    'fasilitas' => $fasilitasString,
                    'alamat' => $faker->address(),
                    // Dikosongkan, tampilan View Anda yang sebelumnya sudah otomatis pakai gambar placeholder jika null
                    'foto' => null, 
                    // Format nomor WA Indonesia (Contoh: 0812345678)
                    'whatsapp' => '08' . $faker->numerify('##########'), 
                ]);
            }
        }
    }
}