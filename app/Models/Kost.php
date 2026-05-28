<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nama', 'harga', 'deskripsi', 'fasilitas', 'is_sekitar_unsulbar', 'is_verified', 'foto', 'whatsapp'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Tambahkan Relasi HasOne ke Model Alamat
    public function alamatKost()
    {
        return $this->hasOne(Alamat::class, 'kost_id');
    }
}