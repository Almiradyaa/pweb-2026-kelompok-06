<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Penulis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Helper untuk menyediakan data navigasi sidebar pustakawan secara konsisten.
     */
    private function sidebarData(string $activeNav = 'dashboard'): array
    {
        return [
            'adminName'     => Auth::user()->name ?? 'Pustakawan',
            'activeNav'     => $activeNav,
            'backUrl'       => route('pustakawan.dashboard'),
            'pengaturanUrl' => route('profile.edit'),
            'dashboardUrl'  => route('pustakawan.dashboard'),
            'pinjamBukuUrl' => route('admin.sirkulasi.index'),
            'aktivitasUrl'  => route('admin.sirkulasi.index'),
        ];
    }

    /**
     * Menampilkan daftar koleksi buku untuk pustakawan (view: pustakawan.kelola-buku).
     */
    public function index(Request $request)
    {
        $query = Buku::with('penulis');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhereHas('penulis', function ($qp) use ($search) {
                      $qp->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $bukuList = $query->latest()->get();

        $bukuItems = $bukuList->map(function ($buku) {
            $tags = [];
            if ($buku->created_at && $buku->created_at->gt(now()->subDays(14))) {
                $tags[] = 'Baru';
            }
            $tags[] = !empty($buku->kategori) ? $buku->kategori : 'Fiksi';

            return [
                'id'      => $buku->id,
                'url'     => route('buku.edit', $buku->id),
                'judul'   => $buku->judul,
                'penulis' => $buku->penulis->nama ?? 'Penulis Tidak Diketahui',
                'tags'    => $tags,
                'cover'   => $buku->cover_path
                    ? 'storage/' . $buku->cover_path
                    : 'images/book-5.png',
                'stok'    => $buku->stok,
            ];
        })->toArray();

        return view('pustakawan.kelola-buku', array_merge($this->sidebarData('dashboard'), [
            'bukuList'        => $bukuList,
            'bukuItems'       => $bukuItems,
            'tambahBukuUrl'   => route('buku.create'),
            'editBukuBaseUrl' => url('/buku'),
            'defaultQuery'    => $request->search ?? '',
            'defaultFilter'   => $request->kategori ?? '',
        ]));
    }

    /**
     * Menampilkan form tambah buku baru (view: pustakawan.tambah-buku).
     */
    public function create()
    {
        $penulisList = Penulis::orderBy('nama')->get();

        return view('pustakawan.tambah-buku', array_merge($this->sidebarData('dashboard'), [
            'penulisList'     => $penulisList,
            'saveAction'      => route('buku.store'),
            'cancelUrl'       => route('buku.index'),
            'backUrl'         => route('buku.index'),
            'coverUrl'        => asset('images/book-5.png'),
            'defaultJudul'    => old('title', old('judul', '')),
            'defaultPenulis'  => old('author', old('penulis_nama', '')),
            'defaultKategori' => old('category', 'Fiksi'),
            'defaultTahun'    => old('release_year', old('tahun_terbit', date('Y'))),
            'defaultStok'     => old('stock', old('stok', 1)),
            'defaultSinopsis' => old('synopsis', old('deskripsi', '')),
        ]));
    }

    /**
     * Menyimpan data buku baru beserta unggah sampul & berkas PDF.
     */
    public function store(Request $request)
    {
        // Petakan nama field dari form UI Frontend (title, author, category, release_year, stock, synopsis)
        $request->merge([
            'judul'        => $request->input('judul', $request->input('title')),
            'penulis_nama' => $request->input('penulis_nama', $request->input('author')),
            'kategori'     => $request->input('kategori', $request->input('category')) ?: 'Fiksi',
            'tahun_terbit' => $request->input('tahun_terbit', $request->input('release_year')),
            'stok'         => $request->input('stok', $request->input('stock')),
            'deskripsi'    => $request->input('deskripsi', $request->input('synopsis')),
        ]);

        if (!$request->filled('penulis_id') && $request->filled('penulis_nama')) {
            $penulis = Penulis::firstOrCreate(
                ['nama' => trim($request->penulis_nama)],
                ['negara' => 'Indonesia']
            );
            $request->merge(['penulis_id' => $penulis->id]);
        }

        if (!$request->filled('isbn')) {
            $request->merge(['isbn' => '978' . random_int(1000000000, 9999999999)]);
        }

        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'kategori'     => 'required|in:Anak,Non-fiksi,Fiksi',
            'penulis_id'   => 'required|exists:penulis,id',
            'isbn'         => 'required|string|max:20|unique:buku,isbn',
            'tahun_terbit' => 'required|integer|digits:4|max:' . (date('Y') + 1),
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'cover'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'pdf_file'     => 'nullable|mimes:pdf|max:10240',
            'ebook'        => 'nullable|mimes:pdf|max:10240',
        ], [
            'judul.required'        => 'Judul buku wajib diisi.',
            'penulis_id.required'   => 'Penulis wajib diisi.',
            'kategori.required'     => 'Kategori buku wajib dipilih: Anak, Non-fiksi, atau Fiksi.',
            'isbn.unique'           => 'Nomor ISBN ini sudah terdaftar.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.digits'   => 'Tahun terbit harus 4 digit angka.',
            'stok.required'         => 'Kuota stok lisensi wajib diisi.',
            'cover.image'           => 'Berkas sampul harus berupa gambar.',
            'cover.mimes'           => 'Format gambar sampul harus JPEG, PNG, JPG, atau WEBP.',
            'cover.max'             => 'Ukuran gambar sampul maksimal 2 MB.',
            'pdf_file.mimes'        => 'Berkas e-Book harus berformat PDF.',
            'pdf_file.max'          => 'Ukuran berkas e-Book maksimal 10 MB.',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $pdfInput = $request->file('pdf_file') ?? $request->file('ebook');
        if ($pdfInput) {
            $validated['ebook_path'] = $pdfInput->store('ebooks', 'public');
        }

        unset($validated['pdf_file'], $validated['ebook']);

        Buku::create($validated);

        return redirect()->route('buku.index')->with('success', 'Data buku baru berhasil ditambahkan!');
    }

    /**
     * Mengarahkan tampilan detail buku pustakawan langsung ke halaman edit buku.
     */
    public function show($id)
    {
        return redirect()->route('buku.edit', $id);
    }

    /**
     * Menampilkan form edit buku (view: pustakawan.edit-buku).
     */
    public function edit($id)
    {
        $buku = Buku::with('penulis')->findOrFail($id);
        $penulisList = Penulis::orderBy('nama')->get();

        return view('pustakawan.edit-buku', array_merge($this->sidebarData('dashboard'), [
            'buku'            => $buku,
            'penulisList'     => $penulisList,
            'backUrl'         => route('buku.index'),
            'updateAction'    => route('buku.update', $buku->id),
            'deleteAction'    => route('buku.destroy', $buku->id),
            'coverUrl'        => $buku->cover_path
                ? asset('storage/' . $buku->cover_path)
                : asset('images/book-5.png'),
            'defaultJudul'    => old('title', old('judul', $buku->judul)),
            'defaultPenulis'  => old('author', old('penulis_nama', $buku->penulis->nama ?? '')),
            'defaultKategori' => old('category', $buku->kategori ?? 'Fiksi'),
            'defaultTahun'    => old('release_year', old('tahun_terbit', $buku->tahun_terbit)),
            'defaultStok'     => old('stock', old('stok', $buku->stok)),
            'defaultSinopsis' => old('synopsis', old('deskripsi', $buku->deskripsi ?? '')),
        ]));
    }

    /**
     * Memperbarui data buku dan menghapus berkas lama jika diunggah berkas baru.
     */
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->merge([
            'judul'        => $request->input('judul', $request->input('title')),
            'penulis_nama' => $request->input('penulis_nama', $request->input('author')),
            'kategori'     => $request->input('kategori', $request->input('category')) ?: ($buku->kategori ?? 'Fiksi'),
            'tahun_terbit' => $request->input('tahun_terbit', $request->input('release_year')),
            'stok'         => $request->input('stok', $request->input('stock')),
            'deskripsi'    => $request->input('deskripsi', $request->input('synopsis')),
        ]);

        if (!$request->filled('penulis_id') && $request->filled('penulis_nama')) {
            $penulis = Penulis::firstOrCreate(
                ['nama' => trim($request->penulis_nama)],
                ['negara' => 'Indonesia']
            );
            $request->merge(['penulis_id' => $penulis->id]);
        }

        if (!$request->filled('isbn')) {
            $request->merge(['isbn' => $buku->isbn]);
        }

        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'penulis_id'   => 'required|exists:penulis,id',
            'kategori'     => 'required|in:Anak,Non-fiksi,Fiksi',
            'isbn'         => 'required|string|max:20|unique:buku,isbn,' . $id,
            'tahun_terbit' => 'required|integer|digits:4|max:' . (date('Y') + 1),
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'cover'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'pdf_file'     => 'nullable|mimes:pdf|max:10240',
            'ebook'        => 'nullable|mimes:pdf|max:10240',
        ], [
            'judul.required'      => 'Judul buku wajib diisi.',
            'kategori.required'   => 'Kategori buku wajib dipilih.',
            'isbn.unique'         => 'Nomor ISBN ini sudah terdaftar pada buku lain.',
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit angka.',
            'cover.mimes'         => 'Format gambar sampul harus JPEG, PNG, JPG, atau WEBP.',
            'cover.max'           => 'Ukuran gambar sampul maksimal 2 MB.',
            'pdf_file.mimes'      => 'Berkas e-Book harus berformat PDF.',
            'pdf_file.max'        => 'Ukuran berkas e-Book maksimal 10 MB.',
        ]);

        if ($request->hasFile('cover')) {
            if ($buku->cover_path && Storage::disk('public')->exists($buku->cover_path)) {
                Storage::disk('public')->delete($buku->cover_path);
            }
            $validated['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $pdfInput = $request->file('pdf_file') ?? $request->file('ebook');
        if ($pdfInput) {
            if ($buku->ebook_path && Storage::disk('public')->exists($buku->ebook_path)) {
                Storage::disk('public')->delete($buku->ebook_path);
            }
            $validated['ebook_path'] = $pdfInput->store('ebooks', 'public');
        }

        unset($validated['pdf_file'], $validated['ebook']);

        $buku->update($validated);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus data buku beserta berkas sampul & PDF dari storage.
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover_path && Storage::disk('public')->exists($buku->cover_path)) {
            Storage::disk('public')->delete($buku->cover_path);
        }

        if ($buku->ebook_path && Storage::disk('public')->exists($buku->ebook_path)) {
            Storage::disk('public')->delete($buku->ebook_path);
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku dan berkasnya berhasil dihapus permanen!');
    }
}