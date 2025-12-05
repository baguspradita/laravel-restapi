<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Komentar;
use App\Models\Berita;
use App\Models\User;

class KomentarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            return;
        }

        $beritas = Berita::all();
        foreach ($beritas as $b) {
            Komentar::create([
                'user_id' => $user->id,
                'berita_id' => $b->id,
                'konten' => 'Komentar contoh pada berita: ' . $b->judul,
            ]);
        }
    }
}
