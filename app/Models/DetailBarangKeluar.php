<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailBarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'detail_barang_keluar';
    protected $primaryKey = 'id_detail_keluar';
    public $timestamps = false;

    protected $fillable = [
        'id_keluar',
        'id_barang',
        'jumlah',
        'keterangan',
    ];

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class, 'id_keluar', 'id_keluar');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
