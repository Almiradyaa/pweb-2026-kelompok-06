<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnggotaAreaController extends Controller
{
    private function resolveCover(?Buku $buku): string
    {
        $rawCover = $buku?->cover_path ?? $buku?->cover ?? null;

        if (! $rawCover) {
            return asset('images/book-3.png');
        }

        if (Str::startsWith($rawCover, ['http://', 'https://'])) {
            return $rawCover;
        }

        if (Str::startsWith($rawCover, ['images/', 'storage/'])) {
            return asset($rawCover);
        }

        if (Storage::disk('public')->exists(ltrim($rawCover, '/'))) {
            return asset('storage/' . ltrim($rawCover, '/'));
        }

        if (file_exists(public_path(ltrim($rawCover, '/')))) {
            return asset(ltrim($rawCover, '/'));
        }

        return asset('images/book-3.png');
    }

    private function resolveEbook(?Buku $buku): ?string
    {
        $rawEbook = $buku?->ebook_path ?? $buku?->ebook ?? null;

        if ($rawEbook) {
            if (Str::startsWith($rawEbook, ['http://', 'https://'])) {
                return $rawEbook;
            }

            if (Str::startsWith($rawEbook, ['storage/', 'books/'])) {
                return asset($rawEbook);
            }

            if (Storage::disk('public')->exists(ltrim($rawEbook, '/'))) {
                return asset('storage/' . ltrim($rawEbook, '/'));
            }

            if (file_exists(public_path(ltrim($rawEbook, '/')))) {
                return asset(ltrim($rawEbook, '/'));
            }
        }

        if (file_exists(public_path('books/sample-books.pdf'))) {
            return asset('books/sample-books.pdf');
        }

        if (file_exists(public_path('books/sample-book.pdf'))) {
            return asset('books/sample-book.pdf');
        }

        return null;
    }

    private function resolveCategories(Buku $buku): array
    {
        if (! empty($buku->kategori)) {
            $parsed = array_values(array_filter(array_map('trim', explode(',', $buku->kategori))));
            if (! empty($parsed)) {
                return $parsed;
            }
        }

        return ['Fiksi'];
    }

    private function formatBookCard(Buku $buku, ?string $slug = null): array
    {
        $categories = $this->resolveCategories($buku);
        $cover      = $this->resolveCover($buku);
        $synopsis   = $buku->deskripsi ?? $buku->sinopsis ?? 'Belum ada sinopsis untuk buku ini.';

        return [
            'id'           => $buku->id,
            'slug'         => $slug ?? (Str::slug($buku->judul) ?: 'buku-' . $buku->id),
            'url'          => route('buku.detail.view', ['id' => $buku->id]),
            'title'        => $buku->judul,
            'author'       => $buku->penulis->nama ?? 'Penulis Tidak Diketahui',
            'category'     => $categories[0] ?? 'Fiksi',
            'categories'   => $categories,
            'cover'        => $cover,
            'cover_url'    => $cover,
            'stock'        => (int) ($buku->stok ?? 0),
            'release_year' => $buku->tahun_terbit ?? '-',
            'synopsis'     => $synopsis,
            'is_new'       => $buku->created_at && $buku->created_at->gte(now()->subDays(14)),
        ];
    }

    private function formatBooksMaster(Collection $bukus): array
    {
        $master = [];

        foreach ($bukus as $buku) {
            $slug = Str::slug($buku->judul) ?: 'buku-' . $buku->id;
            if (isset($master[$slug])) {
                $slug .= '-' . $buku->id;
            }

            $master[$slug] = $this->formatBookCard($buku, $slug);
        }

        return $master;
    }

    private function filterBukusQuery(Request $request)
    {
        $query = Buku::with('penulis')->latest();

        if ($request->filled('q')) {
            $search = trim((string) $request->query('q'));
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('penulis', function ($qp) use ($search) {
                        $qp->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        return $query;
    }

    public function landing(Request $request)
    {
        $allBukus     = Buku::with('penulis')->withCount('peminjaman')->latest()->get();
        $popularBukus = $allBukus->sortByDesc('peminjaman_count')->take(4)->values();
        $catalogBukus = $request->filled('q')
            ? $this->filterBukusQuery($request)->get()
            : $allBukus;

        return view('anggota.landing', [
            'booksMaster'  => $this->formatBooksMaster($allBukus),
            'popularBooks' => $popularBukus->map(fn (Buku $b) => $this->formatBookCard($b))->toArray(),
            'catalogBooks' => $catalogBukus->map(fn (Buku $b) => $this->formatBookCard($b))->toArray(),
            'bukus'        => $catalogBukus,
            'searchQuery'  => (string) $request->query('q', ''),
        ]);
    }

    public function catalog(Request $request)
    {
        $allBukus     = Buku::with('penulis')->latest()->get();
        $catalogBukus = $request->filled('q')
            ? $this->filterBukusQuery($request)->get()
            : $allBukus;

        $user    = Auth::user();
        $anggota = $user?->anggota;

        $borrowedBooks = [];
        $queuedBooks   = [];
        $historyBooks  = [];

        if ($anggota) {
            $loans = Peminjaman::with('buku.penulis')
                ->where('anggota_id', $anggota->id)
                ->latest()
                ->get();

            foreach ($loans as $loan) {
                if (! $loan->buku) {
                    continue;
                }

                $buku       = $loan->buku;
                $cover      = $this->resolveCover($buku);
                $borrowedAt = $loan->tanggal_pinjam ? Carbon::parse($loan->tanggal_pinjam) : $loan->created_at;
                $dueAt      = $loan->tanggal_kembali_rencana ? Carbon::parse($loan->tanggal_kembali_rencana) : null;

                if ($loan->status === 'dipinjam') {
                    $borrowedBooks[] = [
                        'id'               => $loan->id,
                        'buku_id'          => $buku->id,
                        'title'            => $buku->judul,
                        'author'           => $buku->penulis->nama ?? 'Penulis Tidak Diketahui',
                        'cover'            => $cover,
                        'borrowed_at'      => $borrowedAt ? $borrowedAt->format('d-m-Y') : '-',
                        'valid_until'      => $dueAt ? $dueAt->format('d-m-Y') : '-',
                        'detail_url'       => route('pinjam.detail', ['id' => $loan->id]),
                        'read_url'         => route('buku.baca', ['id' => $buku->id]),
                        'early_return_url' => route('pinjam.earlyReturn', ['id' => $loan->id]),
                    ];
                } elseif (in_array($loan->status, ['pending', 'waitlist'], true)) {
                    $queuedBooks[] = [
                        'id'           => $loan->id,
                        'buku_id'      => $buku->id,
                        'status'       => $loan->status,
                        'title'        => $buku->judul,
                        'author'       => $buku->penulis->nama ?? 'Penulis Tidak Diketahui',
                        'cover'        => $cover,
                        'status_text'  => $loan->status === 'pending'
                            ? 'Menunggu persetujuan pustakawan.'
                            : 'Sedang mengantre.',
                        'available_at' => $dueAt ? $dueAt->format('d-m-Y') : '-',
                        'detail_url'   => route('pinjam.detail', ['id' => $loan->id]),
                    ];
                } elseif (in_array($loan->status, ['dikembalikan', 'ditolak'], true)) {
                    $periode = 'all';
                    if ($borrowedAt) {
                        if ($borrowedAt->gte(now()->subDays(7))) {
                            $periode = '1w';
                        } elseif ($borrowedAt->gte(now()->subMonth())) {
                            $periode = '1m';
                        } elseif ($borrowedAt->gte(now()->subMonths(3))) {
                            $periode = '3m';
                        } elseif ($borrowedAt->gte(now()->subMonths(6))) {
                            $periode = '6m';
                        }
                    }

                    $historyBooks[] = [
                        'id'              => $loan->id,
                        'buku_id'         => $buku->id,
                        'status'          => $loan->status,
                        'title'           => $buku->judul,
                        'author'          => $buku->penulis->nama ?? 'Penulis Tidak Diketahui',
                        'cover'           => $cover,
                        'borrowed_at'     => $borrowedAt ? $borrowedAt->format('d-m-Y') : '-',
                        'borrowed_at_iso' => $borrowedAt ? $borrowedAt->format('Y-m-d') : '',
                        'expired_at'      => $dueAt ? $dueAt->format('d-m-Y') : '-',
                        'returned_at'     => $loan->tanggal_dikembalikan
                            ? Carbon::parse($loan->tanggal_dikembalikan)->format('d-m-Y')
                            : '-',
                        'periode'         => $periode,
                        'detail_url'      => route('pinjam.detail', ['id' => $loan->id]),
                    ];
                }
            }
        }

        return view('anggota.catalog', [
            'userName'      => $user->name ?? 'Pengunjung',
            'booksMaster'   => $this->formatBooksMaster($allBukus),
            'catalogBooks'  => $catalogBukus->map(fn (Buku $b) => $this->formatBookCard($b))->toArray(),
            'bukus'         => $catalogBukus,
            'borrowedBooks' => $borrowedBooks,
            'queuedBooks'   => $queuedBooks,
            'historyBooks'  => $historyBooks,
            'searchQuery'   => (string) $request->query('q', ''),
        ]);
    }

    public function detailBuku(Request $request, ?int $id = null)
    {
        $bukuId = $id ?? $request->query('id');
        $buku   = $bukuId
            ? Buku::with('penulis')->findOrFail($bukuId)
            : Buku::with('penulis')->first();

        $user    = Auth::user();
        $anggota = $user?->anggota;

        $pinjamanAktif = null;
        if ($anggota && $buku) {
            $pinjamanAktif = Peminjaman::where('anggota_id', $anggota->id)
                ->where('buku_id', $buku->id)
                ->whereIn('status', ['pending', 'waitlist', 'dipinjam'])
                ->latest()
                ->first();
        }

        $bookPayload = $buku ? array_merge($this->formatBookCard($buku), [
            'borrow_date'     => now()->format('d/m/Y'),
            'due_date'        => now()->addDays(7)->format('d/m/Y'),
            'borrow_action'   => route('pinjam.store'),
            'available_again' => now()->addDays(7)->format('d-m-Y'),
            'return_date'     => now()->addDays(14)->format('d-m-Y'),
            'queue_action'    => route('pinjam.store'),
        ]) : null;

        $similarModels = $buku
            ? Buku::with('penulis')->where('id', '!=', $buku->id)->latest()->take(3)->get()
            : collect();

        $similarBooks = $similarModels->map(fn (Buku $item) => $this->formatBookCard($item))->toArray();

        return view('anggota.detail-buku', [
            'userName'      => $user->name ?? 'Pengunjung',
            'buku'          => $buku,
            'book'          => $bookPayload,
            'similarBooks'  => ! empty($similarBooks) ? $similarBooks : null,
            'pinjamanAktif' => $pinjamanAktif,
        ]);
    }

    public function dashboard()
    {
        $user = Auth::user();

        if (($user->role ?? null) === 'pustakawan') {
            return redirect()->route('pustakawan.dashboard');
        }

        $anggota = $user->anggota;
        $bukus   = Buku::with('penulis')->latest()->get();

        $riwayatPinjam = $anggota
            ? Peminjaman::with('buku.penulis')
                ->where('anggota_id', $anggota->id)
                ->latest()
                ->get()
            : collect();

        $ringkasan = [
            'menunggu'     => $riwayatPinjam->whereIn('status', ['pending', 'waitlist'])->count(),
            'dipinjam'     => $riwayatPinjam->where('status', 'dipinjam')->count(),
            'dikembalikan' => $riwayatPinjam->where('status', 'dikembalikan')->count(),
        ];

        $coverUrls = [];
        foreach ($riwayatPinjam as $item) {
            if ($item->buku && ! isset($coverUrls[$item->buku->id])) {
                $coverUrls[$item->buku->id] = $this->resolveCover($item->buku);
            }
        }

        return view('anggota.dashboard', [
            'userName'      => $user->name,
            'anggota'       => $anggota,
            'booksMaster'   => $this->formatBooksMaster($bukus),
            'riwayatPinjam' => $riwayatPinjam,
            'ringkasan'     => $ringkasan,
            'coverUrls'     => $coverUrls,
        ]);
    }

    public function pinjamDetail(Request $request, ?int $id = null)
    {
        $user    = Auth::user();
        $anggota = $user->anggota;

        $pinjamanId = $id ?? $request->query('id');
        $peminjaman = null;

        if ($anggota) {
            $query = Peminjaman::with('buku.penulis')->where('anggota_id', $anggota->id);

            $peminjaman = $pinjamanId
                ? $query->findOrFail($pinjamanId)
                : $query->whereIn('status', ['pending', 'waitlist', 'dipinjam'])->latest()->first();
        } elseif ($pinjamanId) {
            abort(404);
        }

        $rawStatus = $peminjaman?->status;
        $status = match ($rawStatus) {
            'pending', 'waitlist' => 'antre',
            'dipinjam'            => 'dipinjam',
            'dikembalikan'        => 'dikembalikan',
            'ditolak'             => 'ditolak',
            default               => null,
        };

        $buku = $peminjaman?->buku;

        $borrowedAt = $peminjaman?->tanggal_pinjam
            ? Carbon::parse($peminjaman->tanggal_pinjam)
            : now();
        $expiredAt  = $peminjaman?->tanggal_kembali_rencana
            ? Carbon::parse($peminjaman->tanggal_kembali_rencana)
            : now()->addDays(7);
        $remaining  = max(0, now()->startOfDay()->diffInDays($expiredAt->startOfDay(), false)) . ' hari';

        $bookPayload = $buku ? array_merge($this->formatBookCard($buku), [
            'peminjaman_id'    => $peminjaman->id,
            'raw_status'       => $rawStatus,
            'available_again'  => $expiredAt->format('d-m-Y'),
            'queue_expired_at' => $expiredAt->copy()->addDays(5)->format('d-m-Y'),
            'borrowed_at'      => $borrowedAt->format('d-m-Y'),
            'expired_at'       => $expiredAt->format('d-m-Y'),
            'returned_at'      => $peminjaman->tanggal_dikembalikan
                ? Carbon::parse($peminjaman->tanggal_dikembalikan)->format('d-m-Y')
                : '-',
            'remaining_days'   => $remaining,
            'read_url'         => route('buku.baca', ['id' => $buku->id]),
            'early_return_url' => route('pinjam.earlyReturn', ['id' => $peminjaman->id]),
            'detail_buku_url'  => route('buku.detail.view', ['id' => $buku->id]),
        ]) : null;

        return view('anggota.pinjam-detail', [
            'userName'   => $user->name,
            'peminjaman' => $peminjaman,
            'book'       => $bookPayload,
            'status'     => $status,
            'rawStatus'  => $rawStatus,
        ]);
    }

    public function bacaBuku(Request $request, ?int $id = null)
    {
        $bukuId = $id ?? $request->query('id');
        $buku   = $bukuId
            ? Buku::with('penulis')->findOrFail($bukuId)
            : Buku::with('penulis')->first();

        $user       = Auth::user();
        $anggota    = $user?->anggota;
        $peminjaman = null;

        if ($anggota && $buku) {
            $peminjaman = Peminjaman::where('anggota_id', $anggota->id)
                ->where('buku_id', $buku->id)
                ->latest()
                ->first();
        }

        $backUrl = $peminjaman
            ? route('pinjam.detail', ['id' => $peminjaman->id])
            : ($buku ? route('buku.detail.view', ['id' => $buku->id]) : route('dashboard'));

        return view('anggota.baca-buku', [
            'userName'  => $user->name ?? 'Anggota',
            'buku'      => $buku,
            'bookTitle' => $buku->judul ?? 'Baca E-Book',
            'pdfUrl'    => $this->resolveEbook($buku),
            'backUrl'   => $backUrl,
        ]);
    }
}