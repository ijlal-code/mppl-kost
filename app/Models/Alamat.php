<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alamat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kost_id', 'kota', 'kecamatan', 'kelurahan', 'alamat'
    ];

    // Relasi kembali ke model Kost
    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }
}