<?php

namespace App\Http\Controllers;

use App\Mail\StatusPeminjamanMail;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PeminjamanController extends Controller
{
    /**
     * Helper data sidebar pustakawan secara konsisten.
     */
    private function sidebarData(string $activeNav = 'pinjam-buku'): array
    {
        return [
            'adminName'     => Auth::user()->name ?? 'Pustakawan',
            'activeNav'     => $activeNav,
            'backUrl'       => route('pustakawan.dashboard'),
            'pengaturanUrl' => route('profile.edit'),
            'dashboardUrl'  => route('pustakawan.dashboard'),
            'pinjamBukuUrl' => route('admin.sirkulasi.index'),
            'aktivitasUrl'  => route('admin.sirkulasi.riwayat'),
        ];
    }

    /**
     * ==========================================
     * SISI ANGGOTA (PEMBACA DIGITAL)
     * ==========================================
     */

    /**
     * 1. Pengajuan Peminjaman oleh Anggota
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'catatan' => 'nullable|string',
        ]);

        $user = Auth::user();

        if (!$user || !$user->anggota) {
            return redirect()->back()->with('error', 'Profil anggota Anda belum terdaftar.');
        }

        $anggota = $user->anggota;

        if ($anggota->is_banned ?? false) {
            return redirect()->back()->with('error', 'Akun Anda sedang diblokir sementara oleh pustakawan.');
        }

        $buku = Buku::findOrFail($request->buku_id);

        // Cek duplikasi peminjaman yang masih berjalan
        $existingPinjam = Peminjaman::where('anggota_id', $anggota->id)
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['pending', 'dipinjam', 'waitlist'])
            ->first();

        if ($existingPinjam) {
            return redirect()->back()->with('error', 'Kamu sudah mengajukan/meminjam buku ini.');
        }

        // Tentukan status awal berdasarkan kuota lisensi digital
        $statusAwal = ($buku->stok > 0) ? 'pending' : 'waitlist';

        Peminjaman::create([
            'anggota_id'              => $anggota->id,
            'buku_id'                 => $buku->id,
            'tanggal_pinjam'          => Carbon::now(),
            'tanggal_kembali_rencana' => Carbon::now()->addDays(7),
            'status'                  => $statusAwal,
            'catatan'                 => $request->catatan,
        ]);

        $pesan = ($statusAwal === 'pending')
            ? 'Pengajuan peminjaman berhasil dikirim! Menunggu konfirmasi Pustakawan.'
            : 'Kuota lisensi buku sedang penuh. Kamu telah dimasukkan ke dalam daftar antrean (waitlist).';

        return redirect()->back()->with('success', $pesan);
    }

    /**
     * 2. Pengembalian Mandiri Lebih Awal (Early Return) oleh Anggota
     */
    public function earlyReturn($id)
    {
        $user = Auth::user();

        if (!$user || !$user->anggota) {
            return redirect()->back()->with('error', 'Profil anggota Anda belum terdaftar.');
        }

        $anggota = $user->anggota;

        $peminjaman = Peminjaman::where('id', $id)
            ->where('anggota_id', $anggota->id)
            ->where('status', 'dipinjam')
            ->firstOrFail();

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status'               => 'dikembalikan',
                'tanggal_dikembalikan' => Carbon::now(),
            ]);

            $peminjaman->buku->increment('stok');

            $nextWaitlist = Peminjaman::where('buku_id', $peminjaman->buku_id)
                ->where('status', 'waitlist')
                ->orderBy('created_at', 'asc')
                ->first();

            if ($nextWaitlist) {
                $nextWaitlist->update(['status' => 'pending']);
            }
        });

        return redirect()->back()->with('success', 'Akses buku berhasil dikembalikan lebih awal.');
    }

    /**
     * ==========================================
     * SISI PUSTAKAWAN (ADMINISTRATOR SIRKULASI)
     * ==========================================
     */

    /**
     * 3. Menampilkan Antrean & Pengajuan Peminjaman (view: pustakawan.antrean)
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota.user', 'buku.penulis']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['pending', 'waitlist', 'dipinjam']);
        }

        $sirkulasiList = $query->latest()->get();

        // Petakan ke format array yang diharapkan pustakawan/antrean.blade.php
        $antreanItems = $sirkulasiList->map(function ($item) {
            $tglMasuk = $item->created_at ? $item->created_at->format('d/m/Y') : '-';
            $tglTersedia = $item->tanggal_pinjam
                ? Carbon::parse($item->tanggal_pinjam)->format('d/m/Y')
                : '-';
            $tglKedaluwarsa = $item->tanggal_kembali_rencana
                ? Carbon::parse($item->tanggal_kembali_rencana)->format('d/m/Y')
                : '-';

            return [
                'id'          => $item->id,
                'status'      => $item->status,
                'email'       => $item->anggota->user->email ?? '-',
                'judul'       => $item->buku->judul ?? '-',
                'penulis'     => $item->buku->penulis->nama ?? '-',
                'masuk'       => $tglMasuk,
                'tersedia'    => $tglTersedia,
                'kedaluwarsa' => $tglKedaluwarsa,
            ];
        })->toArray();

        return view('pustakawan.antrean', array_merge($this->sidebarData('pinjam-buku'), [
            'sirkulasiList' => $sirkulasiList,
            'antreanItems'  => $antreanItems,
        ]));
    }

    /**
     * 3b. Menampilkan Riwayat Peminjaman Baru / Aktivitas (view: pustakawan.peminjaman-baru)
     */
    public function riwayat(Request $request)
    {
        $riwayatList = Peminjaman::with(['anggota.user', 'buku.penulis'])
            ->latest()
            ->get();

        $peminjamanItems = $riwayatList->map(function ($item) {
            $tglPinjam = $item->tanggal_pinjam ? Carbon::parse($item->tanggal_pinjam) : $item->created_at;
            $tglKembali = $item->tanggal_kembali_rencana ? Carbon::parse($item->tanggal_kembali_rencana) : null;

            // Tentukan kategori filter periode untuk dropdown histori di frontend
            $periode = 'sejak_awal';
            if ($tglPinjam) {
                if ($tglPinjam->gte(now()->subDays(7))) {
                    $periode = 'minggu_ini';
                } elseif ($tglPinjam->gte(now()->subMonth())) {
                    $periode = 'bulan_ini';
                } elseif ($tglPinjam->gte(now()->subMonths(6))) {
                    $periode = '6_bulan';
                }
            }

            $stokTersedia = $item->buku->stok ?? 0;
            $sedangDipinjam = $item->buku
                ? Peminjaman::where('buku_id', $item->buku_id)->where('status', 'dipinjam')->count()
                : 0;

            return [
                'id'             => $item->id,
                'status'         => $item->status,
                'judul'          => $item->buku->judul ?? '-',
                'penulis'        => $item->buku->penulis->nama ?? '-',
                'peminjam'       => $item->anggota->user->name ?? '-',
                'tanggal_pinjam' => $tglPinjam ? $tglPinjam->format('d/m/Y') : '-',
                'kedaluwarsa'    => $tglKembali ? $tglKembali->format('d/m/Y') : '-',
                'stok_tersedia'  => $stokTersedia,
                'stok_total'     => $stokTersedia + $sedangDipinjam,
                'periode'        => $periode,
            ];
        })->toArray();

        return view('pustakawan.peminjaman-baru', array_merge($this->sidebarData('aktivitas'), [
            'peminjamanItems' => $peminjamanItems,
            'riwayatList'     => $riwayatList,
        ]));
    }

    /**
     * 4. Persetujuan Peminjaman oleh Pustakawan (Approve) + Notifikasi Email
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota.user'])->findOrFail($id);

        if ($peminjaman->status !== 'pending') {
            return redirect()->back()->with('error', 'Transaksi ini tidak dalam status menunggu persetujuan.');
        }

        if ($peminjaman->buku->stok <= 0) {
            return redirect()->back()->with('error', 'Kuota lisensi buku sedang habis.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->buku->decrement('stok');

            $peminjaman->update([
                'status'                  => 'dipinjam',
                'tanggal_pinjam'          => Carbon::now(),
                'tanggal_kembali_rencana' => Carbon::now()->addDays(7),
            ]);
        });

        if ($peminjaman->anggota && $peminjaman->anggota->user) {
            try {
                Mail::to($peminjaman->anggota->user->email)->send(new StatusPeminjamanMail($peminjaman));
            } catch (\Throwable $e) {
                // Tetap lanjutkan proses meski konfigurasi SMTP belum diisi
            }
        }

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui dan email notifikasi terkirim!');
    }

    /**
     * 5. Penolakan Peminjaman oleh Pustakawan (Reject) + Notifikasi Email
     */
    public function reject($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota.user'])->findOrFail($id);

        if ($peminjaman->status !== 'pending') {
            return redirect()->back()->with('error', 'Transaksi ini tidak dapat ditolak.');
        }

        $peminjaman->update([
            'status' => 'ditolak',
        ]);

        if ($peminjaman->anggota && $peminjaman->anggota->user) {
            try {
                Mail::to($peminjaman->anggota->user->email)->send(new StatusPeminjamanMail($peminjaman));
            } catch (\Throwable $e) {
                // Tetap lanjutkan proses meski konfigurasi SMTP belum diisi
            }
        }

        return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil ditolak dan email notifikasi terkirim!');
    }

    /**
     * 6. Pencatatan Pengembalian Buku oleh Pustakawan (Return)
     */
    public function returnBook($id)
    {
        $peminjaman = Peminjaman::with(['buku'])->findOrFail($id);

        if ($peminjaman->status !== 'dipinjam') {
            return redirect()->back()->with('error', 'Buku ini tidak dalam status aktif dipinjam.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status'               => 'dikembalikan',
                'tanggal_dikembalikan' => Carbon::now(),
            ]);

            $peminjaman->buku->increment('stok');

            $nextWaitlist = Peminjaman::where('buku_id', $peminjaman->buku_id)
                ->where('status', 'waitlist')
                ->orderBy('created_at', 'asc')
                ->first();

            if ($nextWaitlist) {
                $nextWaitlist->update(['status' => 'pending']);
            }
        });

        return redirect()->back()->with('success', 'Pengembalian buku berhasil dicatat dan kuota stok diperbarui.');
    }
}