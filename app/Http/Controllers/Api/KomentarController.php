<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function index($beritaId)
    {
        $berita = Berita::with(['komentar.user'])->find($beritaId);
        if (!$berita) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($berita->komentar);
    }

    public function store(Request $request, $beritaId)
    {
        $request->validate([
            'konten' => 'required|string',
        ]);

        $berita = Berita::find($beritaId);
        if (!$berita) {
            return response()->json(['message' => 'Berita not found'], 404);
        }

        $user = $request->user();

        $komentar = Komentar::create([
            'user_id' => $user->id,
            'berita_id' => $berita->id,
            'konten' => $request->input('konten'),
        ]);

        return response()->json($komentar, 201);
    }
}
