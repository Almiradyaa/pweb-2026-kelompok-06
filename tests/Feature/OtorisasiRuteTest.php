<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtorisasiRuteTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Data provider untuk rute-rute khusus Pustakawan beserta metode HTTP yang valid.
     */
    public static function rutePustakawanProvider(): array
    {
        return [
            'kelola penulis (index)' => ['get', '/admin/penulis'],
            'tambah penulis (store)' => ['post', '/admin/penulis'],
            'kelola buku (index)'    => ['get', '/buku'],
            'tambah buku (store)'    => ['post', '/buku'],
            'sirkulasi (index)'      => ['get', '/admin/sirkulasi'],
            'kelola anggota (index)' => ['get', '/admin/anggota'],
        ];
    }

    /**
     * Menguji bahwa Anggota ditolak (403 Forbidden) saat mengakses rute Pustakawan.
     *
     * @dataProvider rutePustakawanProvider
     */
    public function test_anggota_ditolak_di_rute_pustakawan(string $metode, string $url): void
    {
        $user = Anggota::factory()->create()->user;

        $this->actingAs($user)->{$metode}($url)->assertForbidden();
    }

    /**
     * Menguji bahwa Pustakawan dapat mengakses rute kelola penulis dan anggota (200 OK).
     */
    public function test_pustakawan_bisa_membuka_kelola_penulis_dan_anggota(): void
    {
        $pustakawan = User::factory()->create(['role' => 'pustakawan']);

        $response = $this->actingAs($pustakawan)->get('/admin/penulis');
        $response->assertStatus(200);

        $response = $this->actingAs($pustakawan)->get('/admin/anggota');
        $response->assertStatus(200);
    }
}