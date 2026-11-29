<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_can_access_katalog(): void
    {
        $response = $this->get('/katalog');

        $response->assertOk();
    }

    public function test_anggota_can_access_katalog(): void
    {
        /** @var User $anggota */
        $anggota = User::factory()->create([
            'role' => 'anggota',
        ]);

        $response = $this->actingAs($anggota)->get('/katalog');

        $response->assertOk();
    }

    public function test_pustakawan_can_access_katalog(): void
    {
        /** @var User $pustakawan */
        $pustakawan = User::factory()->create([
            'role' => 'pustakawan',
        ]);

        $response = $this->actingAs($pustakawan)->get('/katalog');

        $response->assertOk();
    }

    public function test_pengunjung_can_access_detail_buku(): void
    {
        $response = $this->get('/detail-buku');

        $response->assertOk();
    }
}
