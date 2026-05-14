<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder Akun Superadmin
        User::create([
            'name' => 'Superadmin Kost',
            'email' => 'superadmin@mppl.com',
            'password' => Hash::make('password123'), // Password untuk login
            'role' => 'superadmin',
        ]);
        
        // 1. Buat 1 User dummy (Pemilik Kost)
        $user = User::factory()->create([
            'name' => 'Budi Pemilik Kost',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'), // Password login: password
        ]);

        // 2. Buat data Kost dummy yang terhubung dengan user Budi
        $kosts = [
            [
                'nama' => 'Kost Eksklusif Mawar',
                'harga' => 1500000,
                'deskripsi' => 'Kost eksklusif khusus pria/wanita dengan bangunan baru yang bersih, nyaman, dan tenang. Lokasi sangat strategis dekat dengan kampus dan pusat perbelanjaan. Akses gerbang 24 jam dengan CCTV.',
                'fasilitas' => "- AC\n- Kamar Mandi Dalam (Shower & Closet Duduk)\n- WiFi High Speed\n- Kasur Springbed & Lemari Pakaian\n- Dapur Umum",
                'alamat' => 'Jl. Mawar Merah No. 12, Kebayoran Baru, Jakarta Selatan',
                'foto' => null, // null agar menggunakan placeholder di tampilan
                'whatsapp' => '081234567890',
            ],
            [
                'nama' => 'Kost Melati Asri',
                'harga' => 800000,
                'deskripsi' => 'Kost murah meriah cocok untuk mahasiswa atau pekerja. Lingkungan sangat asri dan ramah. Banyak warung makan murah di sekitar area kost. Listrik sudah termasuk dalam harga sewa bulanan.',
                'fasilitas' => "- Kipas Angin\n- Kamar Mandi Luar\n- Kasur & Meja Belajar\n- Parkir Motor Luas\n- Jemuran Pakaian",
                'alamat' => 'Jl. Melati Putih Gang 4 No. 45, Sleman, Yogyakarta',
                'foto' => null,
                'whatsapp' => '089876543210',
            ],
            [
                'nama' => 'Kost Anggrek Premium',
                'harga' => 2500000,
                'deskripsi' => 'Premium coliving space. Cocok untuk profesional muda. Desain kamar estetik minimalis ala Skandinavia. Sudah termasuk layanan pembersihan kamar 1 minggu sekali.',
                'fasilitas' => "- Full Furnished\n- Smart TV & AC\n- Water Heater\n- Kolam Renang Bersama\n- Gym Area",
                'alamat' => 'Kawasan SCBD, Jl. Anggrek Raya, Jakarta Pusat',
                'foto' => null,
                'whatsapp' => '081122334455',
            ],
        ];

        // Masukkan data kost ke database menggunakan relasi
        foreach ($kosts as $kostData) {
            $user->kosts()->create($kostData); 
            // Catatan: Pastikan di model User.php Anda sudah memiliki relasi:
            // public function kosts() { return $this->hasMany(Kost::class); }
        }
    }
}