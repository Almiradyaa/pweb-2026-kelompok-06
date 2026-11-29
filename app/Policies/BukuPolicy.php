<?php

namespace App\Policies;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;

class BukuPolicy
{
    /**
     * Boleh membaca e-book: pustakawan, atau anggota yang sedang meminjam
     * buku ini dan belum melewati tenggat pengembalian.
     */
    public function baca(User $user, Buku $buku): bool
    {
        if ($user->isPustakawan()) {
            return true;
        }

        if (! $user->isAnggota() || ! $user->anggota) {
            return false;
        }

        return Peminjaman::query()
            ->where('anggota_id', $user->anggota->id)
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali_rencana', '>=', now()->toDateString())
            ->exists();
    }
}