<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Santri extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis', 'nama', 'alamat', 'tanggal_lahir', 'jenis_kelamin', 'kamar_id'
    ];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }
    

    public function riwayatPerpindahan()
    {
        return $this->hasMany(RiwayatPerpindahan::class);
    }
    public function riwayatKeluar()
    {
    return $this->hasMany(RiwayatPerpindahan::class, 'kamar_asal_id');
    }

public function riwayatMasuk()
{
    return $this->hasMany(RiwayatPerpindahan::class, 'kamar_tujuan_id');
}

}
