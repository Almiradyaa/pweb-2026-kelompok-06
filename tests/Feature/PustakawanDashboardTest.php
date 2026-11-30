<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PustakawanDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function buatPustakawan(): User
    {
        return User::factory()->create([
            'role' => 'pustakawan',
        ]);
    }

    private function buatTransaksi(string $status, int $jumlah = 1): void
    {
        $anggota = Anggota::factory()->create();
        $buku = Buku::factory()->create();

        for ($i = 0; $i < $jumlah; $i++) {
            Peminjaman::factory()->create([
                'anggota_id'           => $anggota->id,
                'buku_id'              => $buku->id,
                'status'               => $status,
                'tanggal_dikembalikan' => $status === 'dikembalikan' ? now() : null,
            ]);
        }
    }

    public function test_dashboard_menghitung_jumlah_transaksi_pending(): void
    {
        $pustakawan = $this->buatPustakawan();
        $this->buatTransaksi('pending', 2);

        $response = $this->actingAs($pustakawan)->get(route('pustakawan.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', fn (array $stats) => $stats['peminjaman_baru'] === 2);
    }

    public function test_dashboard_menghitung_jumlah_transaksi_waitlist(): void
    {
        $pustakawan = $this->buatPustakawan();
        $this->buatTransaksi('waitlist', 3);

        $response = $this->actingAs($pustakawan)->get(route('pustakawan.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', fn (array $stats) => $stats['antrean'] === 3);
    }

    public function test_dashboard_menghitung_jumlah_transaksi_dipinjam(): void
    {
        $pustakawan = $this->buatPustakawan();
        $this->buatTransaksi('dipinjam', 2);

        $response = $this->actingAs($pustakawan)->get(route('pustakawan.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', fn (array $stats) => $stats['dipinjam'] === 2);
    }

    public function test_dashboard_menghitung_jumlah_transaksi_dikembalikan(): void
    {
        $pustakawan = $this->buatPustakawan();
        $this->buatTransaksi('dikembalikan', 4);

        $response = $this->actingAs($pustakawan)->get(route('pustakawan.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', fn (array $stats) => $stats['dikembalikan'] === 4);
    }

    public function test_dashboard_menangani_transaksi_ditolak_dengan_benar(): void
    {
        $pustakawan = $this->buatPustakawan();
        $this->buatTransaksi('ditolak', 2);

        $response = $this->actingAs($pustakawan)->get(route('pustakawan.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', function (array $stats) {
            return $stats['peminjaman_baru'] === 0
                && $stats['antrean'] === 0
                && $stats['dipinjam'] === 0
                && $stats['dikembalikan'] === 0;
        });
        $response->assertViewHas('aktivitasTerbaru', function (array $aktivitas) {
            return count($aktivitas) === 2 && $aktivitas[0]['status'] === 'ditolak';
        });
        $response->assertSee('Ditolak');
    }

    public function test_dashboard_aman_saat_data_transaksi_kosong(): void
    {
        $pustakawan = $this->buatPustakawan();

        $response = $this->actingAs($pustakawan)->get(route('pustakawan.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', [
            'buku'            => 0,
            'anggota'         => 0,
            'dipinjam'        => 0,
            'peminjaman_baru' => 0,
            'antrean'         => 0,
            'dikembalikan'    => 0,
        ]);
        $response->assertSee('Belum ada aktivitas peminjaman tercatat pada sistem.');
    }

    public function test_dashboard_akurat_dengan_kombinasi_semua_status(): void
    {
        $pustakawan = $this->buatPustakawan();
        $this->buatTransaksi('pending', 2);
        $this->buatTransaksi('waitlist', 3);
        $this->buatTransaksi('dipinjam', 1);
        $this->buatTransaksi('dikembalikan', 4);
        $this->buatTransaksi('ditolak', 2);

        $response = $this->actingAs($pustakawan)->get(route('pustakawan.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', [
            'buku'            => 5,
            'anggota'         => 5,
            'dipinjam'        => 1,
            'peminjaman_baru' => 2,
            'antrean'         => 3,
            'dikembalikan'    => 4,
        ]);
    }
}
