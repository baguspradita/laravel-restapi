<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $list = Berita::withCount('komentar')->orderBy('created_at', 'desc')->get();
        return response()->json($list);
    }

    public function show($id)
    {
        $berita = Berita::with(['komentar.user'])->find($id);
        if (!$berita) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($berita);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'penulis' => 'required|string|max:255',
            'foto_url' => 'nullable|url',
        ]);

        try {
            $berita = Berita::create($validated);
            return response()->json([
                'message' => 'Berita berhasil ditambahkan',
                'data' => $berita
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan berita',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
