<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    protected $fillable = [
        'judul',
        'konten',
        'penulis',
        'foto_url',
    ];

    public function komentar()
    {
        return $this->hasMany(Komentar::class, 'berita_id');
    }
}
