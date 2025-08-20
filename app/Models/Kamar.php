<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kamar', 'kapasitas'];

    // Relasi: satu kamar punya banyak santri
    public function santris()
    {
        return $this->hasMany(Santri::class, 'kamar_id');
    }
}
