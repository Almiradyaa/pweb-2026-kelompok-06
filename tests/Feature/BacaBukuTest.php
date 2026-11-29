<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BacaBukuTest extends TestCase
{
    use RefreshDatabase;

    private function bukuDenganEbook(): Buku
    {
        Storage::fake('local');
        Storage::disk('local')->put('ebooks/uji.pdf', '%PDF-1.4 isi uji');

        return Buku::factory()->create(['ebook_path' => 'ebooks/uji.pdf']);
    }

    private function pinjam(Anggota $anggota, Buku $buku, string $status, string $tenggat): Peminjaman
    {
        return Peminjaman::factory()->create([
            'anggota_id'              => $anggota->id,
            'buku_id'                 => $buku->id,
            'status'                  => $status,
            'tanggal_kembali_rencana' => $tenggat,
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $buku = $this->bukuDenganEbook();

        $this->get("/baca/{$buku->id}/berkas")->assertRedirect('/login');
    }

    public function test_anggota_yang_sedang_meminjam_bisa_membaca(): void
    {
        $buku = $this->bukuDenganEbook();
        $anggota = Anggota::factory()->create();
        $this->pinjam($anggota, $buku, 'dipinjam', now()->addDays(3)->toDateString());

        $this->actingAs($anggota->user)
            ->get("/baca/{$buku->id}/berkas")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_halaman_pembaca_terbuka_untuk_peminjam_aktif(): void
    {
        $this->withoutVite();
        $buku = $this->bukuDenganEbook();
        $anggota = Anggota::factory()->create();
        $this->pinjam($anggota, $buku, 'dipinjam', now()->addDays(3)->toDateString());

        $this->actingAs($anggota->user)->get("/baca/{$buku->id}")->assertOk();
    }

    public function test_anggota_tanpa_peminjaman_ditolak(): void
    {
        $buku = $this->bukuDenganEbook();
        $anggota = Anggota::factory()->create();

        $this->actingAs($anggota->user)->get("/baca/{$buku->id}/berkas")->assertForbidden();
    }

    public function test_peminjaman_yang_belum_disetujui_tidak_boleh_membaca(): void
    {
        $buku = $this->bukuDenganEbook();
        $anggota = Anggota::factory()->create();
        $this->pinjam($anggota, $buku, 'pending', now()->addDays(3)->toDateString());

        $this->actingAs($anggota->user)->get("/baca/{$buku->id}/berkas")->assertForbidden();
    }

    public function test_akses_tertutup_setelah_tenggat_lewat(): void
    {
        $buku = $this->bukuDenganEbook();
        $anggota = Anggota::factory()->create();
        $this->pinjam($anggota, $buku, 'dipinjam', now()->subDay()->toDateString());

        $this->actingAs($anggota->user)->get("/baca/{$buku->id}/berkas")->assertForbidden();
    }

    public function test_anggota_tidak_bisa_membaca_buku_yang_dipinjam_orang_lain(): void
    {
        $buku = $this->bukuDenganEbook();
        $pemilik = Anggota::factory()->create();
        $penyusup = Anggota::factory()->create();
        $this->pinjam($pemilik, $buku, 'dipinjam', now()->addDays(3)->toDateString());

        $this->actingAs($penyusup->user)->get("/baca/{$buku->id}/berkas")->assertForbidden();
    }

    public function test_pustakawan_bisa_membaca(): void
    {
        $buku = $this->bukuDenganEbook();
        $pustakawan = User::factory()->create(['role' => 'pustakawan']);

        $this->actingAs($pustakawan)->get("/baca/{$buku->id}/berkas")->assertOk();
    }

    public function test_berkas_yang_hilang_menghasilkan_404(): void
    {
        Storage::fake('local');
        $buku = Buku::factory()->create(['ebook_path' => null]);
        $anggota = Anggota::factory()->create();
        $this->pinjam($anggota, $buku, 'dipinjam', now()->addDays(3)->toDateString());

        $this->actingAs($anggota->user)->get("/baca/{$buku->id}/berkas")->assertNotFound();
    }
}