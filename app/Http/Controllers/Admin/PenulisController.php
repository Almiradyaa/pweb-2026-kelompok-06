<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenulisRequest;
use App\Models\Penulis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenulisController extends Controller
{
    public function index(Request $request): View
    {
        $penulis = Penulis::query()
            ->withCount('buku')
            ->when($request->query('q'), fn ($query, $cari) => $query->where('nama', 'like', "%{$cari}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.penulis.index', compact('penulis'));
    }

    public function create(): View
    {
        return view('admin.penulis.form', ['penulis' => new Penulis()]);
    }

    public function store(PenulisRequest $request): RedirectResponse
    {
        Penulis::create($request->validated());

        return redirect()->route('admin.penulis.index')
            ->with('status', 'Penulis berhasil ditambahkan.');
    }

    public function edit(Penulis $penulis): View
    {
        return view('admin.penulis.form', compact('penulis'));
    }

    public function update(PenulisRequest $request, Penulis $penulis): RedirectResponse
    {
        $penulis->update($request->validated());

        return redirect()->route('admin.penulis.index')
            ->with('status', 'Penulis berhasil diperbarui.');
    }

    public function destroy(Penulis $penulis): RedirectResponse
    {
        if ($penulis->buku()->exists()) {
            return redirect()->route('admin.penulis.index')
                ->with('error', 'Penulis tidak dapat dihapus karena masih memiliki buku.');
        }

        $penulis->delete();

        return redirect()->route('admin.penulis.index')
            ->with('status', 'Penulis berhasil dihapus.');
    }
}