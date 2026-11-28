<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PustakawanDashboardController extends Controller
{
    /**
     * Dashboard pustakawan: angka dari database dan sampul buku terbaru.
     */
    public function index(): View
    {
        $stats = [
            'buku' => Buku::count(),
            'anggota' => Anggota::count(),
            'dipinjam' => Peminjaman::where('status', 'dipinjam')
                ->whereNull('tanggal_dikembalikan')
                ->count(),
            'peminjaman_baru' => Peminjaman::where('status', 'antre')->count(),
            'antrean' => Peminjaman::where('status', 'antre')
                ->distinct('anggota_id')
                ->count('anggota_id'),
            'dikembalikan' => Peminjaman::whereNotNull('tanggal_dikembalikan')->count(),
        ];

        // Sampul buku terbaru, urut dari yang paling baru ditambahkan.
        // Diisi sampai 10 untuk lima tumpukan (masing-masing dua sampul).
        $sampul = Buku::whereNotNull('cover_path')
            ->latest('created_at')
            ->take(10)
            ->get()
            ->map(fn (Buku $buku) => Storage::url($buku->cover_path))
            ->values()
            ->all();

        return view('pustakawan.dashboard', compact('stats', 'sampul'));
    }
}
