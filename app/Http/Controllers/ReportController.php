<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $query = StockMovement::with(['barang', 'user']);

        // FILTER TANGGAL
        if ($start && $end) {
            $query->whereBetween('tanggal', [$start, $end]);
        }

        $transactions = $query
            ->latest()
            ->get();

        // SUMMARY
        $barangMasuk = $transactions
            ->where('tipe', 'IN')
            ->sum('jumlah');

        $barangKeluar = $transactions
            ->where('tipe', 'OUT')
            ->sum('jumlah');

        return response()->json([
            'summary' => [
                'barang_masuk' => $barangMasuk,
                'barang_keluar' => $barangKeluar,
                'total_transaksi' => $transactions->count(),
                'total_barang' => Barang::count(),

            ],
            'transactions' => $transactions
        ]);
    }
}