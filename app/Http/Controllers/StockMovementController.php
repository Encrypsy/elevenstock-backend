<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{

    public function chart()
    {
        $data = StockMovement::select(
            'tanggal',
            DB::raw("SUM(CASE WHEN tipe = 'IN' THEN jumlah ELSE 0 END) as stockIn"),
            DB::raw("SUM(CASE WHEN tipe = 'OUT' THEN jumlah ELSE 0 END) as stockOut")
        )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        return response()->json($data);
    }

    public function index()
    {
        return StockMovement::with(['barang', 'user'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->latest()
            ->take(10) // ambil 10 terbaru
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required',
            'tipe' => 'required|in:IN,OUT,TRANSFER',
            'jumlah' => 'required|integer',
        ]);

        $movement = StockMovement::create([
            'id_barang' => $request->id_barang,
            'tipe' => $request->tipe,
            'jumlah' => $request->jumlah,
            'tanggal' => now(),
            'user_id' => Auth::id(), // 🔥 INI YANG PENTING
        ]);

        return response()->json($movement);
    }

    public function show($id)
    {
        return StockMovement::with('barang')->findOrFail($id);
    }
}
