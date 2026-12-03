<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PustakawanDashboardController extends Controller
{
    private function resolveCoverUrl(?string $path, string $fallback): string
    {
        if (blank($path)) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $trimmed = ltrim($path, '/');

        if (Str::startsWith($trimmed, ['images/', 'storage/'])) {
            return asset($trimmed);
        }

        return asset('storage/' . $trimmed);
    }

    public function index(Request $request)
    {
        $stats = [
            'buku'            => Buku::count(),
            'anggota'         => Anggota::count(),
            'dipinjam'        => Peminjaman::where('status', 'dipinjam')->count(),
            'peminjaman_baru' => Peminjaman::where('status', 'pending')->count(),
            'antrean'         => Peminjaman::where('status', 'waitlist')->count(),
            'dikembalikan'    => Peminjaman::where('status', 'dikembalikan')->count(),
        ];

        $fallbackCovers = [
            asset('images/book-1.png'),
            asset('images/book-3.png'),
            asset('images/book-7.png'),
            asset('images/book-5.png'),
            asset('images/book-2.png'),
            asset('images/book-4.png'),
            asset('images/book-6.png'),
            asset('images/book-8.png'),
            asset('images/book-9.png'),
            asset('images/book-3.png'),
        ];

        $rawCovers = Buku::whereNotNull('cover_path')
            ->latest()
            ->take(10)
            ->pluck('cover_path')
            ->values()
            ->all();

        $sampul = [];
        for ($i = 0; $i < 10; $i++) {
            $sampul[$i] = $this->resolveCoverUrl($rawCovers[$i] ?? null, $fallbackCovers[$i]);
        }

        $antreanTerbaru = Peminjaman::with(['anggota.user', 'buku.penulis'])
            ->whereIn('status', ['pending', 'waitlist'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id'          => $item->id,
                    'email'       => $item->anggota->user->email ?? '-',
                    'judul'       => $item->buku->judul ?? '-',
                    'penulis'     => $item->buku->penulis->nama ?? '-',
                    'masuk'       => $item->created_at ? $item->created_at->format('d/m/Y') : '-',
                    'tersedia'    => $item->tanggal_pinjam ? Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') : '-',
                    'kedaluwarsa' => $item->tanggal_kembali_rencana ? Carbon::parse($item->tanggal_kembali_rencana)->format('d/m/Y') : '-',
                ];
            })->toArray();

        $aktivitasTerbaru = Peminjaman::with(['anggota.user', 'buku'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'peminjam' => $item->anggota->user->name ?? '-',
                    'judul'    => $item->buku->judul ?? '-',
                    'status'   => $item->status,
                    'tanggal'  => $item->created_at ? $item->created_at->format('d/m/Y') : '-',
                ];
            })->toArray();

        return view('pustakawan.dashboard', [
            'adminName'        => Auth::user()->name ?? 'Pustakawan',
            'activeNav'        => 'dashboard',
            'pengaturanUrl'    => route('profile.edit'),
            'dashboardUrl'     => route('pustakawan.dashboard'),
            'pinjamBukuUrl'    => route('admin.sirkulasi.index'),
            'aktivitasUrl'     => route('admin.sirkulasi.riwayat'),
            'kelolaBukuUrl'    => route('buku.index'),
            'kelolaPenulisUrl' => route('admin.penulis.index'),
            'kelolaAnggotaUrl' => route('admin.anggota.index'),
            'stats'            => $stats,
            'sampul'           => $sampul,
            'antreanTerbaru'   => $antreanTerbaru,
            'aktivitasTerbaru' => $aktivitasTerbaru,
        ]);
    }
}