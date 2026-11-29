<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Penulis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar koleksi buku untuk admin/pustakawan.
     */
    public function index(Request $request)
    {
        $query = Buku::with('penulis');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
        }

        $bukuList = $query->latest()->paginate(10)->withQueryString();

        return view('admin.buku.index', compact('bukuList'));
    }

    /**
     * Menampilkan form tambah buku baru.
     */
    public function create()
    {
        $penulisList = Penulis::all();
        return view('admin.buku.create', compact('penulisList'));
    }

    /**
     * Menyimpan data buku baru beserta unggah sampul & berkas PDF.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'penulis_id'   => 'required|exists:penulis,id',
            'isbn'         => 'required|string|max:20|unique:buku,isbn',
            'tahun_terbit' => 'required|integer|digits:4|max:' . (date('Y') + 1),
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'cover'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Maks 2MB
            'ebook'        => 'nullable|mimes:pdf|max:10240',                    // Maks 10MB
        ], [
            'judul.required'        => 'Judul buku wajib diisi.',
            'penulis_id.required'   => 'Penulis wajib dipilih.',
            'isbn.required'         => 'Nomor ISBN wajib diisi.',
            'isbn.unique'           => 'Nomor ISBN ini sudah terdaftar.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'stok.required'         => 'Kuota stok lisensi wajib diisi.',
            'cover.image'           => 'Berkas sampul harus berupa gambar.',
            'cover.mimes'           => 'Format gambar sampul yang diizinkan: JPEG, PNG, JPG, WEBP.',
            'cover.max'             => 'Ukuran gambar sampul maksimal 2 MB.',
            'ebook.mimes'           => 'Berkas e-Book harus berformat PDF.',
            'ebook.max'             => 'Ukuran berkas e-Book maksimal 10 MB.',
        ]);

        // Simpan Berkas Gambar Sampul jika diunggah
        if ($request->hasFile('cover')) {
            $validated['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        // Simpan Berkas PDF e-Book jika diunggah
        if ($request->hasFile('ebook')) {
            $validated['ebook_path'] = $request->file('ebook')->store('ebooks', 'public');
        }

        Buku::create($validated);

        return redirect()->route('admin.buku.index')->with('success', 'Data buku baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail buku.
     */
    public function show($id)
    {
        $buku = Buku::with('penulis')->findOrFail($id);
        return view('admin.buku.show', compact('buku'));
    }

    /**
     * Menampilkan form edit buku.
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $penulisList = Penulis::all();
        return view('admin.buku.edit', compact('buku', 'penulisList'));
    }

    /**
     * Memperbarui data buku dan menghapus berkas lama jika diunggah berkas baru.
     */
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'penulis_id'   => 'required|exists:penulis,id',
            'isbn'         => 'required|string|max:20|unique:buku,isbn,' . $id,
            'tahun_terbit' => 'required|integer|digits:4|max:' . (date('Y') + 1),
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'cover'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'ebook'        => 'nullable|mimes:pdf|max:10240',
        ], [
            'judul.required'      => 'Judul buku wajib diisi.',
            'isbn.unique'         => 'Nomor ISBN ini sudah terdaftar pada buku lain.',
            'cover.mimes'         => 'Format gambar sampul yang diizinkan: JPEG, PNG, JPG, WEBP.',
            'cover.max'           => 'Ukuran gambar sampul maksimal 2 MB.',
            'ebook.mimes'         => 'Berkas e-Book harus berformat PDF.',
            'ebook.max'           => 'Ukuran berkas e-Book maksimal 10 MB.',
        ]);

        // Jika mengunggah Sampul Baru, hapus sampul lama dari storage
        if ($request->hasFile('cover')) {
            if ($buku->cover_path && Storage::disk('public')->exists($buku->cover_path)) {
                Storage::disk('public')->delete($buku->cover_path);
            }
            $validated['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        // Jika mengunggah PDF Baru, hapus PDF lama dari storage
        if ($request->hasFile('ebook')) {
            if ($buku->ebook_path && Storage::disk('public')->exists($buku->ebook_path)) {
                Storage::disk('public')->delete($buku->ebook_path);
            }
            $validated['ebook_path'] = $request->file('ebook')->store('ebooks', 'public');
        }

        $buku->update($validated);

        return redirect()->route('admin.buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus data buku beserta berkas sampul & PDF dari storage.
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus berkas sampul dari storage jika ada
        if ($buku->cover_path && Storage::disk('public')->exists($buku->cover_path)) {
            Storage::disk('public')->delete($buku->cover_path);
        }

        // Hapus berkas PDF dari storage jika ada
        if ($buku->ebook_path && Storage::disk('public')->exists($buku->ebook_path)) {
            Storage::disk('public')->delete($buku->ebook_path);
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Data buku dan berkasnya berhasil dihapus permanen!');
    }
}