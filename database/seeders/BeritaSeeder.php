<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = [
            [
                'judul' => 'Peluncuran Aplikasi Baru Membuat Heboh',
                'konten' => 'Sebuah aplikasi baru dirilis hari ini dengan fitur menarik yang memudahkan pengguna.',
                'penulis' => 'Redaksi',
                'foto_url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&q=80',
            ],
            [
                'judul' => 'Komunitas Lokal Adakan Bakti Sosial',
                'konten' => 'Komunitas setempat mengumpulkan bantuan dan membagikannya ke warga sekitar.',
                'penulis' => 'Reporter',
                'foto_url' => 'https://images.unsplash.com/photo-1559027615-cd2628902d4a?w=600&q=80',
            ],
            [
                'judul' => 'Inovasi Teknologi untuk Pertanian',
                'konten' => 'Teknologi baru membantu petani meningkatkan produktivitas dan efisiensi.',
                'penulis' => 'Tech Desk',
                'foto_url' => 'https://images.unsplash.com/photo-1516321318423-f06f70d504f0?w=600&q=80',
            ],
        ];

        foreach ($samples as $s) {
            Berita::create($s);
        }
    }
}
