<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailBarangKeluar;
use App\Models\DetailBarangMasuk;
use Illuminate\Http\Request;

class LaporanTransaksiController extends Controller
{
    public function ringkasan(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        $detailMasuk = DetailBarangMasuk::query()->with('barangMasuk');
        $detailKeluar = DetailBarangKeluar::query()->with('barangKeluar');

        if ($request->filled('tanggal_awal')) {
            $detailMasuk->whereHas('barangMasuk', fn ($q) => $q->whereDate('tanggal', '>=', $request->tanggal_awal));
            $detailKeluar->whereHas('barangKeluar', fn ($q) => $q->whereDate('tanggal', '>=', $request->tanggal_awal));
        }

        if ($request->filled('tanggal_akhir')) {
            $detailMasuk->whereHas('barangMasuk', fn ($q) => $q->whereDate('tanggal', '<=', $request->tanggal_akhir));
            $detailKeluar->whereHas('barangKeluar', fn ($q) => $q->whereDate('tanggal', '<=', $request->tanggal_akhir));
        }

        $totalMasuk = (clone $detailMasuk)->sum('jumlah');
        $totalKeluar = (clone $detailKeluar)->sum('jumlah');
        $nilaiMasuk = (clone $detailMasuk)->selectRaw('COALESCE(SUM(jumlah * harga_beli), 0) as total')->value('total');
        $stokMenipis = Barang::whereColumn('stok', '<=', 'stok_minimum')->count();

        return response()->json([
            'periode' => [
                'tanggal_awal' => $request->tanggal_awal,
                'tanggal_akhir' => $request->tanggal_akhir,
            ],
            'ringkasan' => [
                'total_barang_masuk' => (int) $totalMasuk,
                'total_barang_keluar' => (int) $totalKeluar,
                'selisih_stok' => (int) ($totalMasuk - $totalKeluar),
                'total_nilai_pembelian' => (float) $nilaiMasuk,
                'jumlah_barang_stok_menipis' => $stokMenipis,
            ],
        ]);
    }

    public function stokMenipis()
    {
        $data = Barang::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        return response()->json($data);
    }
}
