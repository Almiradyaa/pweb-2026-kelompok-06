<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BacaBukuController extends Controller
{
    /**
     * Halaman pembaca. Otorisasi dijaga middleware can:baca,buku pada rute.
     */
    public function show(Buku $buku): View
    {
        return view('anggota.baca-buku', [
            'bookTitle'   => $buku->judul,
            'pdfUrl'      => route('baca.berkas', $buku),
            'initialPage' => 1,
            'backUrl'     => route('katalog'),
        ]);
    }

    /**
     * Mengirim berkas PDF dari disk privat. Alamat asli berkas tidak pernah dibuka ke pengguna.
     */
    public function berkas(Buku $buku): StreamedResponse
    {
        abort_unless(
            $buku->ebook_path && Storage::disk('local')->exists($buku->ebook_path),
            404,
            'Berkas e-book tidak ditemukan.'
        );

        return Storage::disk('local')->response($buku->ebook_path, 'buku.pdf', [
            'Content-Type'           => 'application/pdf',
            'Cache-Control'          => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}