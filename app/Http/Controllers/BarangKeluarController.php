<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangKeluarController extends Controller
{
    public function index()
    {
        return BarangKeluar::with(['user', 'details.barang'])
            ->orderByDesc('id_keluar')
            ->get();
    }

    public function show($id)
    {
        return BarangKeluar::with(['user', 'details.barang'])
            ->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis_keluar' => 'required|in:PENJUALAN,RUSAK,TRANSFER,LAINNYA',
            'id_user' => 'required|exists:users,id',
            'details' => 'required|array|min:1',
            'details.*.id_barang' => 'required|exists:barang,id_barang',
            'details.*.jumlah' => 'required|integer|min:1',
            'details.*.keterangan' => 'nullable|string|max:255',
        ]);

        $transaksi = DB::transaction(function () use ($validated) {
            foreach ($validated['details'] as $item) {
                $barang = Barang::findOrFail($item['id_barang']);
                if ($barang->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok barang {$barang->nama_barang} tidak mencukupi.",
                    ]);
                }
            }

            $barangKeluar = BarangKeluar::create([
                'tanggal' => $validated['tanggal'],
                'jenis_keluar' => $validated['jenis_keluar'],
                'id_user' => $validated['id_user'],
            ]);

            foreach ($validated['details'] as $item) {
                DetailBarangKeluar::create([
                    'id_keluar' => $barangKeluar->id_keluar,
                    'id_barang' => $item['id_barang'],
                    'jumlah' => $item['jumlah'],
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                Barang::where('id_barang', $item['id_barang'])
                    ->decrement('stok', $item['jumlah']);

                StockMovement::create([
                    'id_barang' => $item['id_barang'],
                    'tipe' => 'OUT',
                    'jumlah' => $item['jumlah'],
                    'tanggal' => $validated['tanggal'],
                    'referensi_id' => $barangKeluar->id_keluar,
                ]);

                $barang = Barang::find($item['id_barang']);

                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'activity' => 'Mengeluarkan barang "' . $barang->nama_barang . '" sebanyak ' . $item['jumlah'] . ' ' . $barang->satuan,
                ]);
            }

            return $barangKeluar->load(['user', 'details.barang']);
        });

        return response()->json([
            'message' => 'Transaksi barang keluar berhasil disimpan',
            'data' => $transaksi,
        ], 201);
    }
}
