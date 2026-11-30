<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnggotaRequest;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    public function index(Request $request): View
    {
        $anggotaList = Anggota::query()
            ->with(['user', 'peminjaman.buku'])
            ->when($request->query('q'), function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nomor_anggota', 'like', "%{$cari}%")
                        ->orWhereHas('user', fn ($u) => $u
                            ->where('name', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%"));
                });
            })
            ->orderBy('nomor_anggota')
            ->get();

        // Petakan data Eloquent ke struktur array yang diharapkan pustakawan/kelola-anggota.blade.php
        $anggotaItems = $anggotaList->map(function ($agt) {
            $pinjamanAktif = $agt->peminjaman
                ->whereIn('status', ['approved', 'dipinjam'])
                ->map(fn ($p) => [
                    'judul'          => $p->buku->judul ?? '-',
                    'tanggal_pinjam' => $p->tanggal_pinjam ? date('d/m/Y', strtotime($p->tanggal_pinjam)) : '-',
                    'kedaluwarsa'    => $p->tanggal_kembali_rencana ? date('d/m/Y', strtotime($p->tanggal_kembali_rencana)) : '-',
                ])->values()->toArray();

            return [
                'id'              => $agt->id,
                'nama'            => $agt->user->name ?? '-',
                'email'           => $agt->user->email ?? '-',
                'status'          => ($agt->is_banned ?? false) ? 'Diblokir' : 'Aktif',
                'bergabung_sejak' => $agt->created_at ? $agt->created_at->format('d/m/Y') : '-',
                'pinjaman'        => $pinjamanAktif,
            ];
        })->toArray();

        return view('pustakawan.kelola-anggota', [
            'adminName'     => Auth::user()->name ?? 'Pustakawan',
            'activeNav'     => 'dashboard',
            'backUrl'       => route('pustakawan.dashboard'),
            'pengaturanUrl' => route('profile.edit'),
            'dashboardUrl'  => route('pustakawan.dashboard'),
            'pinjamBukuUrl' => route('admin.sirkulasi.index'),
            'aktivitasUrl'  => route('admin.sirkulasi.index'),
            'anggotaItems'  => $anggotaItems,
            'anggota'       => $anggotaList,
        ]);
    }

    public function create(): View
    {
        $saran = 'AGT-' . str_pad((string) ((Anggota::max('id') ?? 0) + 1), 6, '0', STR_PAD_LEFT);

        return view('admin.anggota.form', [
            'anggota' => new Anggota(['nomor_anggota' => $saran]),
        ]);
    }

    public function store(AnggotaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => $data['password'],
                'role'     => 'anggota',
            ]);

            $user->anggota()->create(
                Arr::only($data, ['nomor_anggota', 'alamat', 'no_telepon'])
            );
        });

        return redirect()->route('admin.anggota.index')
            ->with('status', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota): View
    {
        $anggota->load('user');

        return view('admin.anggota.form', compact('anggota'));
    }

    public function update(AnggotaRequest $request, Anggota $anggota): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $anggota) {
            $user = $anggota->user;
            $user->fill(Arr::only($data, ['name', 'email']));

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();

            $anggota->update(Arr::only($data, ['nomor_anggota', 'alamat', 'no_telepon']));
        });

        return redirect()->route('admin.anggota.index')
            ->with('status', 'Data anggota berhasil diperbarui.');
    }

    public function toggleBan(Anggota $anggota): RedirectResponse
    {
        $anggota->update([
            'is_banned' => ! ($anggota->is_banned ?? false),
        ]);

        $pesan = $anggota->is_banned
            ? 'Akun anggota berhasil diblokir (Ban).'
            : 'Akun anggota berhasil diaktifkan kembali (Unban).';

        return redirect()->route('admin.anggota.index')
            ->with('status', $pesan);
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        if ($anggota->peminjaman()->exists()) {
            return redirect()->route('admin.anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        DB::transaction(function () use ($anggota) {
            $user = $anggota->user;
            $anggota->delete();
            $user->delete();
        });

        return redirect()->route('admin.anggota.index')
            ->with('status', 'Anggota berhasil dihapus.');
    }
}