<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        return BarangMasuk::with(['gudang', 'user', 'details.barang'])
            ->orderByDesc('id_masuk')
            ->get();
    }

    public function show($id)
    {
        return BarangMasuk::with(['gudang', 'user', 'details.barang'])
            ->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'id_gudang' => 'required|exists:gudangs,id',
            'id_user' => 'required|exists:users,id',
            'details' => 'required|array|min:1',
            'details.*.id_barang' => 'required|exists:barang,id_barang',
            'details.*.jumlah' => 'required|integer|min:1',
            'details.*.harga_beli' => 'required|numeric|min:0',
        ]);

        $transaksi = DB::transaction(function () use ($validated) {
            $barangMasuk = BarangMasuk::create([
                'tanggal' => $validated['tanggal'],
                'id_gudang' => $validated['id_gudang'],
                'id_user' => $validated['id_user'],
            ]);

            foreach ($validated['details'] as $item) {
                DetailBarangMasuk::create([
                    'id_masuk' => $barangMasuk->id_masuk,
                    'id_barang' => $item['id_barang'],
                    'jumlah' => $item['jumlah'],
                    'harga_beli' => $item['harga_beli'],
                ]);

                Barang::where('id_barang', $item['id_barang'])
                    ->increment('stok', $item['jumlah']);

                StockMovement::create([
                    'id_barang' => $item['id_barang'],
                    'tipe' => 'IN',
                    'jumlah' => $item['jumlah'],
                    'tanggal' => $validated['tanggal'],
                    'referensi_id' => $barangMasuk->id_masuk,
                ]);

                $barang = Barang::find($item['id_barang']);

                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'activity' => 'Memasukkan barang "' . $barang->nama_barang . '" sebanyak ' . $item['jumlah'] . ' ' . $barang->satuan,
                ]);
            }

            return $barangMasuk->load(['gudang', 'user', 'details.barang']);
        });

        return response()->json([
            'message' => 'Transaksi barang masuk berhasil disimpan',
            'data' => $transaksi,
        ], 201);
    }
}
