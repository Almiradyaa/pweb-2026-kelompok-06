<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Anggota (sementara)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>Daftar Anggota</h1>
    <p><em>Tampilan sementara untuk menguji backend #12, akan digantikan Frontend (#14).</em></p>

    @if (session('status')) <p style="color:green">{{ session('status') }}</p> @endif
    @if (session('error')) <p style="color:red">{{ session('error') }}</p> @endif

    <form method="GET" action="{{ route('admin.anggota.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau nomor">
        <button type="submit">Cari</button>
    </form>

    <p><a href="{{ route('admin.anggota.create') }}">+ Tambah anggota</a></p>

    <table border="1" cellpadding="6">
        <tr>
            <th>Nomor</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Peminjaman</th><th>Aksi</th>
        </tr>
        @forelse ($anggota as $item)
            <tr>
                <td>{{ $item->nomor_anggota }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->user->email }}</td>
                <td>{{ $item->no_telepon }}</td>
                <td>{{ $item->peminjaman_count }}</td>
                <td>
                    <a href="{{ route('admin.anggota.edit', $item) }}">Ubah</a>
                    <form method="POST" action="{{ route('admin.anggota.destroy', $item) }}"
                          style="display:inline" onsubmit="return confirm('Hapus anggota ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data.</td></tr>
        @endforelse
    </table>

    {{ $anggota->links() }}
</body>
</html>