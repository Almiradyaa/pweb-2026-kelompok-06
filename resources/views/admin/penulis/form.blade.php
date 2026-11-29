<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Form Penulis (sementara)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>{{ $penulis->exists ? 'Ubah' : 'Tambah' }} Penulis</h1>

    <form method="POST"
          action="{{ $penulis->exists ? route('admin.penulis.update', $penulis) : route('admin.penulis.store') }}">
        @csrf
        @if ($penulis->exists) @method('PUT') @endif

        <div>
            <label for="nama">Nama</label><br>
            <input id="nama" type="text" name="nama" value="{{ old('nama', $penulis->nama) }}">
            @error('nama') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="negara">Negara</label><br>
            <input id="negara" type="text" name="negara" value="{{ old('negara', $penulis->negara) }}">
            @error('negara') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="biografi">Biografi</label><br>
            <textarea id="biografi" name="biografi" rows="5">{{ old('biografi', $penulis->biografi) }}</textarea>
            @error('biografi') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('admin.penulis.index') }}">Batal</a>
    </form>
</body>
</html>