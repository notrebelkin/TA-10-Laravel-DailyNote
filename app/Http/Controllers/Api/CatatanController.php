<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use Illuminate\Http\Request;

class CatatanController extends Controller
{
    // Menampilkan semua catatan
    public function index()
    {
        return response()->json(
            Catatan::orderBy('id', 'desc')->get(),
            200
        );
    }

    // Menampilkan detail catatan
    public function show($id)
    {
        $catatan = Catatan::find($id);

        if (!$catatan) {
            return response()->json([
                'message' => 'Catatan tidak ditemukan'
            ], 404);
        }

        return response()->json($catatan, 200);
    }

    // Menambahkan catatan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal' => 'required|date',
            'kategori' => 'required|in:Kuliah,Tugas,Pribadi,Lainnya'
        ]);

        $catatan = Catatan::create($validated);

        return response()->json([
            'message' => 'Catatan berhasil ditambahkan',
            'data' => $catatan
        ], 201);
    }

    // Memperbarui catatan
    public function update(Request $request, $id)
    {
        $catatan = Catatan::find($id);

        if (!$catatan) {
            return response()->json([
                'message' => 'Catatan tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal' => 'required|date',
            'kategori' => 'required|in:Kuliah,Tugas,Pribadi,Lainnya'
        ]);

        $catatan->update($validated);

        return response()->json([
            'message' => 'Catatan berhasil diperbarui',
            'data' => $catatan
        ], 200);
    }

    // Menghapus catatan
    public function destroy($id)
    {
        $catatan = Catatan::find($id);

        if (!$catatan) {
            return response()->json([
                'message' => 'Catatan tidak ditemukan'
            ], 404);
        }

        $catatan->delete();

        return response()->json([
            'message' => 'Catatan berhasil dihapus'
        ], 200);
    }
}
