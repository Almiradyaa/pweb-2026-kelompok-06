<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'penulis_id',
        'judul',
        'kategori',
        'isbn',
        'tahun_terbit',
        'stok',
        'deskripsi',
        'cover_path',
        'ebook_path',
    ];

    /**
     * Accessor untuk mendapatkan URL lengkap Sampul Buku
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_path && Storage::disk('public')->exists($this->cover_path)) {
            return asset('storage/' . $this->cover_path);
        }

        return asset('images/default-cover.jpg');
    }

    /**
     * Accessor untuk mendapatkan URL lengkap Berkas PDF e-Book
     */
    public function getEbookUrlAttribute(): ?string
    {
        if ($this->ebook_path && Storage::disk('public')->exists($this->ebook_path)) {
            return asset('storage/' . $this->ebook_path);
        }

        return null;
    }

    /**
     * Relasi ke Model Penulis
     */
    public function penulis()
    {
        return $this->belongsTo(Penulis::class, 'penulis_id');
    }

    /**
     * Relasi ke Model Peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }
}