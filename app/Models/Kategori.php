<?php

namespace App\Models;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kategori'
    ];

    // relasi ke barang (belum dipakai sekarang)
    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
