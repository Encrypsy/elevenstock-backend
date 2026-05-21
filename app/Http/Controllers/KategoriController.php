<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Kategori::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        $kategori = Kategori::create($request->all());

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Menambahkan kategori "' . $kategori->nama_kategori . '"',
        ]);

        return response()->json($kategori, 201);
    }

    public function show($id)
    {
        return Kategori::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $namaLama = $kategori->nama_kategori;

        $kategori->update($request->all());

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Memperbarui nama kategori "' . $namaLama . '" menjadi "' . $kategori->nama_kategori . '"',
        ]);

        return response()->json($kategori);
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Menghapus kategori "' . $kategori->nama_kategori . '"',
        ]);

        $kategori->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ]);
        return response()->json(['message' => 'Deleted']);
    }
}
