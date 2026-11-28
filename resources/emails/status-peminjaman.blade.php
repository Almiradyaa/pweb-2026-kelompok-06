<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Status Peminjaman e-Book</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #FAF9F5; color: #2B3A4A; padding: 20px; }
        .card { background: #ffffff; padding: 25px; border-radius: 10px; border: 1px solid #e5e7eb; max-width: 600px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px solid #C8C868; padding-bottom: 15px; margin-bottom: 20px; }
        .badge-approved { background-color: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 20px; font-weight: bold; }
        .badge-rejected { background-color: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 20px; font-weight: bold; }
        .footer { font-size: 12px; color: #6b7280; text-align: center; margin-top: 25px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h2 style="color: #2B3A4A; margin: 0;">e-Library Bata Butu 📚</h2>
        </div>
        
        <p>Halo, <strong>{{ $peminjaman->anggota->nama_lengkap }}</strong>!</p>

        @if($peminjaman->status === 'dipinjam')
            <p>Kabar gembira! Permintaan peminjaman e-book kamu telah <span class="badge-approved">DISETUJUI</span> oleh pustakawan.</p>
            
            <table style="width: 100%; margin: 20px 0; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Judul Buku:</td>
                    <td>{{ $peminjaman->buku->judul }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Tanggal Pinjam:</td>
                    <td>{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Tenggat Akses (7 Hari):</td>
                    <td>{{ $peminjaman->tanggal_kembali_rencana->format('d M Y') }}</td>
                </tr>
            </table>

            <p>Kamu sudah bisa membaca e-book ini secara langsung di dalam aplikasi melalui dashboard <strong>"Rak Pinjamanku"</strong>.</p>
        @else
            <p>Mohon maaf, pengajuan peminjaman e-book untuk judul <strong>"{{ $peminjaman->buku->judul }}"</strong> telah <span class="badge-rejected">DITOLAK</span> oleh pustakawan.</p>
            <p>Silakan memilih judul buku lain yang tersedia pada Katalog Bata Butu.</p>
        @endif

        <br>
        <p>Salam hangat,<br><strong>Tim Pustakawan Bata Butu</strong></p>

        <div class="footer">
            <p>Email ini dikirimkan secara otomatis oleh sistem e-Library Bata Butu. Harap tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>