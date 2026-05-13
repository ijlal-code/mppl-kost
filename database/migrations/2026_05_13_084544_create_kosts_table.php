<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kosts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->integer('harga');
            $table->text('deskripsi'); // Menambahkan kolom deskripsi
            $table->text('fasilitas');
            $table->text('alamat');
            $table->string('foto')->nullable();
            $table->string('whatsapp'); // Format nomor WA
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kosts');
    }
};