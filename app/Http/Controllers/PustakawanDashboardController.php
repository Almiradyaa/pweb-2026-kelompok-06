<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PustakawanDashboardController extends Controller
{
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

        $sampul = Buku::whereNotNull('cover_path')
            ->latest()
            ->take(10)
            ->pluck('cover_path')
            ->map(fn ($path) => asset('storage/' . $path))
            ->toArray();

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