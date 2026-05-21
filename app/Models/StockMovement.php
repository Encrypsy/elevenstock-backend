<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $table = 'stock_movement';
    protected $primaryKey = 'id_movement';
    public $timestamps = false;

    protected $fillable = [
        'id_barang',
        'tipe',
        'jumlah',
        'tanggal',
        'referensi_id',
        'user_id',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // kalau ada
    }
}
