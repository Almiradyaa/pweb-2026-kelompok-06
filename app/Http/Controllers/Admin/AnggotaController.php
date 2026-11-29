<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnggotaRequest;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    public function index(Request $request): View
    {
        $anggota = Anggota::query()
            ->with('user')
            ->withCount('peminjaman')
            ->when($request->query('q'), function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nomor_anggota', 'like', "%{$cari}%")
                        ->orWhereHas('user', fn ($u) => $u
                            ->where('name', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%"));
                });
            })
            ->orderBy('nomor_anggota')
            ->paginate(10)
            ->withQueryString();

        return view('admin.anggota.index', compact('anggota'));
    }

    public function create(): View
    {
        // Saran nomor anggota; tetap divalidasi unik saat disimpan
        $saran = 'AGT-'.str_pad((string) ((Anggota::max('id') ?? 0) + 1), 6, '0', STR_PAD_LEFT);

        return view('admin.anggota.form', [
            'anggota' => new Anggota(['nomor_anggota' => $saran]),
        ]);
    }

    public function store(AnggotaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'], // di-hash otomatis oleh cast pada model User
                'role' => 'anggota',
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