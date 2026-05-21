<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        return Barang::with(['kategori', 'gudang'])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barang',
            'nama_barang' => 'required',
            'satuan'      => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'gudang_id' => 'nullable|exists:gudangs,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // 🔥 HANDLE FOTO
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('barang', 'public');
            $data['foto'] = $path;
        }

        $barang = Barang::create($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Menambahkan "' . $barang->nama_barang . '"',
        ]);

        return response()->json($barang, 201);
    }

    public function show($id)
    {
        return Barang::with(['kategori', 'gudang'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        if (!$barang) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang,' . $id,
            'nama_barang' => 'required',
            'satuan'      => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'gudang_id' => 'nullable|exists:gudangs,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            // hapus foto lama
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }

            $path = $request->file('foto')->store('barang', 'public');
            $data['foto'] = $path;
        }

        $barang->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'Memperbarui barang "' . $barang->nama_barang . '"',
        ]);

        return response()->json($barang);
    }

    public function destroy($id)
{
    $barang = Barang::findOrFail($id);

    ActivityLog::create([
        'user_id' => Auth::id(),
        'activity' => 'Menghapus barang "' . $barang->nama_barang . '"',
    ]);

    $barang->delete();

    return response()->json([
        'message' => 'Deleted'
    ]);
}
}
