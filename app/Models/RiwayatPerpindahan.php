<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatPerpindahan extends Model
{
    use HasFactory;

    protected $fillable = [
        'santri_id',
        'kamar_asal_id',
        'kamar_tujuan_id',
        'dipindahkan_oleh',
        'waktu_pindah'
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function kamarAsal()
    {
        return $this->belongsTo(Kamar::class, 'kamar_asal_id');
    }

    public function kamarTujuan()
    {
        return $this->belongsTo(Kamar::class, 'kamar_tujuan_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'dipindahkan_oleh');
    }
}

