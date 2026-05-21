<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GudangController extends Controller
{
    public function index()
    {
        return Gudang::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'lokasi' => 'nullable|string'
        ]);

        $gudang = Gudang::create($request->all());

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Menambahkan "' . $gudang->nama_gudang . '"',
        ]);

        return response()->json($gudang, 201);
    }

    public function show($id)
    {
        return Gudang::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $gudang = Gudang::findOrFail($id);

        $namaLama = $gudang->nama_gudang;

        $gudang->update($request->all());

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Memperbarui nama "' . $namaLama . '" menjadi "' . $gudang->nama_kategori . '"',
        ]);

        return response()->json($gudang);
    }

    public function destroy($id)
    {
        $gudang = Gudang::findOrFail($id);
        $gudang->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Menghapus gudang "' . $gudang->nama_kategori . '"',
        ]);


        return response()->json([
            'message' => 'Gudang berhasil dihapus'
        ]);
    }
}
