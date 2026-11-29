<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Penulis (sementara)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>Daftar Penulis</h1>
    <p><em>Tampilan sementara untuk menguji backend #12, akan digantikan Frontend (#14).</em></p>

    @if (session('status')) <p style="color:green">{{ session('status') }}</p> @endif
    @if (session('error')) <p style="color:red">{{ session('error') }}</p> @endif

    <form method="GET" action="{{ route('admin.penulis.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama penulis">
        <button type="submit">Cari</button>
    </form>

    <p><a href="{{ route('admin.penulis.create') }}">+ Tambah penulis</a></p>

    <table border="1" cellpadding="6">
        <tr><th>Nama</th><th>Negara</th><th>Jumlah buku</th><th>Aksi</th></tr>
        @forelse ($penulis as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->negara }}</td>
                <td>{{ $item->buku_count }}</td>
                <td>
                    <a href="{{ route('admin.penulis.edit', $item) }}">Ubah</a>
                    <form method="POST" action="{{ route('admin.penulis.destroy', $item) }}"
                          style="display:inline" onsubmit="return confirm('Hapus penulis ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada data.</td></tr>
        @endforelse
    </table>

    {{ $penulis->links() }}
</body>
</html>