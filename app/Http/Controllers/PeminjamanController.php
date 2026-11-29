<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Mail\StatusPeminjamanMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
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
            // Update status transaksi
            $peminjaman->update([
                'status'               => 'dikembalikan',
                'tanggal_dikembalikan' => Carbon::now(),
            ]);

            // Kembalikan kuota stok buku (+1)
            $peminjaman->buku->increment('stok');

            // Cek jika ada antrean waitlist teratas untuk buku ini, geser otomatis ke pending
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
     * 3. Menampilkan Daftar Sirkulasi untuk Pustakawan
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sirkulasiList = $query->latest()->paginate(15)->withQueryString();

        return view('admin.sirkulasi.index', compact('sirkulasiList'));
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
            // Kurangi stok lisensi buku (-1)
            $peminjaman->buku->decrement('stok');

            // Setujui transaksi (status 'dipinjam') dan tetapkan tenggat 7 hari
            $peminjaman->update([
                'status'                  => 'dipinjam',
                'tanggal_pinjam'          => Carbon::now(),
                'tanggal_kembali_rencana' => Carbon::now()->addDays(7),
            ]);
        });

        // Kirim notifikasi email ke Anggota jika user & email tersedia
        if ($peminjaman->anggota && $peminjaman->anggota->user) {
            Mail::to($peminjaman->anggota->user->email)->send(new StatusPeminjamanMail($peminjaman));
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

        // Kirim notifikasi email penolakan ke Anggota
        if ($peminjaman->anggota && $peminjaman->anggota->user) {
            Mail::to($peminjaman->anggota->user->email)->send(new StatusPeminjamanMail($peminjaman));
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

            // Tambahkan kembali kuota stok buku (+1)
            $peminjaman->buku->increment('stok');

            // Geser antrean waitlist teratas jika ada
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