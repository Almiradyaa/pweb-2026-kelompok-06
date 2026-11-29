<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OtorisasiRuteTest extends TestCase
{
    use RefreshDatabase;

    /** Rute yang hanya boleh diakses pustakawan: [metode, url] */
    public static function rutePustakawan(): array
    {
        return [
            'daftar penulis'       => ['get', '/admin/penulis'],
            'daftar anggota'       => ['get', '/admin/anggota'],
            'sirkulasi'            => ['get', '/admin/sirkulasi'],
            'daftar buku'          => ['get', '/buku'],
            'dashboard pustakawan' => ['get', '/pustakawan/dashboard'],
            'setujui peminjaman'   => ['post', '/admin/sirkulasi/1/approve'],
            'tolak peminjaman'     => ['post', '/admin/sirkulasi/1/reject'],
            'catat pengembalian'   => ['post', '/admin/sirkulasi/1/return'],
        ];
    }

    #[DataProvider('rutePustakawan')]
    public function test_tamu_diarahkan_ke_halaman_login(string $metode, string $url): void
    {
        $this->{$metode}($url)->assertRedirect('/login');
    }

    #[DataProvider('rutePustakawan')]
    public function test_anggota_ditolak_di_rute_pustakawan(string $metode, string $url): void
    {
        $user = Anggota::factory()->create()->user;

        $this->actingAs($user)->{$metode}($url)->assertForbidden();
    }

    public function test_pustakawan_bisa_membuka_kelola_penulis_dan_anggota(): void
    {
        $pustakawan = User::factory()->create(['role' => 'pustakawan']);

        $this->actingAs($pustakawan)->get('/admin/penulis')->assertOk();
        $this->actingAs($pustakawan)->get('/admin/anggota')->assertOk();
    }

    public function test_pustakawan_ditolak_mengajukan_peminjaman(): void
    {
        $pustakawan = User::factory()->create(['role' => 'pustakawan']);

        $this->actingAs($pustakawan)->post('/pinjam', ['buku_id' => 1])->assertForbidden();
    }

    public function test_anggota_tidak_bisa_mengembalikan_peminjaman_milik_orang_lain(): void
    {
        $pemilik = Anggota::factory()->create();
        $penyusup = Anggota::factory()->create();
        $buku = Buku::factory()->create();

        $peminjaman = Peminjaman::factory()->create([
            'anggota_id' => $pemilik->id,
            'buku_id'    => $buku->id,
            'status'     => 'dipinjam',
        ]);

        $this->actingAs($penyusup->user)
            ->post("/pinjam/{$peminjaman->id}/kembali-awal")
            ->assertNotFound();

        $this->assertSame('dipinjam', $peminjaman->fresh()->status);
    }

    public function test_registrasi_tidak_bisa_memilih_role_pustakawan(): void
    {
        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.test',
            'password' => 'password-kuat-123',
            'password_confirmation' => 'password-kuat-123',
            'role' => 'pustakawan',
        ]);

        $this->assertSame('anggota', User::where('email', 'penyusup@example.test')->value('role'));
    }

    public function test_ubah_profil_tidak_bisa_mengubah_role(): void
    {
        $user = Anggota::factory()->create()->user;

        $this->actingAs($user)->patch('/profile', [
            'name' => 'Nama Baru',
            'email' => $user->email,
            'role' => 'pustakawan',
        ])->assertSessionHasNoErrors();

        $this->assertSame('anggota', $user->fresh()->role);
    }

    public function test_dashboard_mengarahkan_pustakawan_ke_dashboard_pustakawan(): void
    {
    $pustakawan = User::factory()->create(['role' => 'pustakawan']);

    $this->actingAs($pustakawan)->get('/dashboard')
        ->assertRedirect(route('pustakawan.dashboard'));
    }
}