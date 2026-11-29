<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Form Anggota (sementara)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>{{ $anggota->exists ? 'Ubah' : 'Tambah' }} Anggota</h1>

    <form method="POST"
          action="{{ $anggota->exists ? route('admin.anggota.update', $anggota) : route('admin.anggota.store') }}">
        @csrf
        @if ($anggota->exists) @method('PUT') @endif

        <div>
            <label for="name">Nama</label><br>
            <input id="name" type="text" name="name" value="{{ old('name', $anggota->user?->name) }}">
            @error('name') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" value="{{ old('email', $anggota->user?->email) }}">
            @error('email') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password">Password {{ $anggota->exists ? '(kosongkan jika tidak diganti)' : '' }}</label><br>
            <input id="password" type="password" name="password">
            @error('password') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation">Konfirmasi password</label><br>
            <input id="password_confirmation" type="password" name="password_confirmation">
        </div>

        <div>
            <label for="nomor_anggota">Nomor anggota</label><br>
            <input id="nomor_anggota" type="text" name="nomor_anggota"
                   value="{{ old('nomor_anggota', $anggota->nomor_anggota) }}">
            @error('nomor_anggota') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="no_telepon">Nomor telepon</label><br>
            <input id="no_telepon" type="text" name="no_telepon"
                   value="{{ old('no_telepon', $anggota->no_telepon) }}">
            @error('no_telepon') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="alamat">Alamat</label><br>
            <textarea id="alamat" name="alamat" rows="4">{{ old('alamat', $anggota->alamat) }}</textarea>
            @error('alamat') <p style="color:red">{{ $message }}</p> @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('admin.anggota.index') }}">Batal</a>
    </form>
</body>
</html>