<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Penulis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuCrudTest extends TestCase
{
    use RefreshDatabase;

    private function buatPustakawan(): User
    {
        return User::factory()->create([
            'role' => 'pustakawan',
        ]);
    }

    private function buatPenulis(): Penulis
    {
        return Penulis::create([
            'nama' => 'Andrea Hirata',
            'biografi' => 'Penulis novel Indonesia',
            'negara' => 'Indonesia',
        ]);
    }

    private function dataBuku(int $penulisId): array
    {
        return [
            'penulis_id' => $penulisId,
            'judul' => 'Laskar Pelangi',
            'isbn' => '9789793062792',
            'tahun_terbit' => 2005,
            'stok' => 10,
            'deskripsi' => 'Novel karya Andrea Hirata',
        ];
    }

    public function test_pustakawan_dapat_melihat_daftar_buku(): void
    {
        $pustakawan = $this->buatPustakawan();

        $response = $this->actingAs($pustakawan)->get('/buku');

        $response->assertOk();
    }

    public function test_pustakawan_dapat_menambahkan_buku(): void
    {
        $pustakawan = $this->buatPustakawan();
        $penulis = $this->buatPenulis();

        $response = $this->actingAs($pustakawan)
            ->post('/buku', $this->dataBuku($penulis->id));

        $this->assertDatabaseHas('buku', [
            'judul' => 'Laskar Pelangi',
            'isbn' => '9789793062792',
        ]);

        $response->assertRedirect(route('buku.index'));
    }

    public function test_pustakawan_dapat_mengubah_buku(): void
    {
        $pustakawan = $this->buatPustakawan();
        $penulis = $this->buatPenulis();

        $buku = Buku::create($this->dataBuku($penulis->id));

        $response = $this->actingAs($pustakawan)
            ->put("/buku/{$buku->id}", [
                'penulis_id' => $penulis->id,
                'judul' => 'Sang Pemimpi',
                'isbn' => '9789793062793',
                'tahun_terbit' => 2006,
                'stok' => 15,
                'deskripsi' => 'Novel lanjutan Laskar Pelangi',
            ]);

        $this->assertDatabaseHas('buku', [
            'id' => $buku->id,
            'judul' => 'Sang Pemimpi',
            'stok' => 15,
        ]);

        $response->assertRedirect(route('buku.index'));
    }

    public function test_pustakawan_dapat_menghapus_buku(): void
    {
        $pustakawan = $this->buatPustakawan();
        $penulis = $this->buatPenulis();

        $buku = Buku::create($this->dataBuku($penulis->id));

        $response = $this->actingAs($pustakawan)
            ->delete("/buku/{$buku->id}");

        $this->assertDatabaseMissing('buku', [
            'id' => $buku->id,
        ]);

        $response->assertRedirect(route('buku.index'));
    }

    public function test_sistem_menolak_isbn_duplikat(): void
    {
        $pustakawan = $this->buatPustakawan();
        $penulis = $this->buatPenulis();

        Buku::create($this->dataBuku($penulis->id));

        $response = $this->actingAs($pustakawan)
            ->post('/buku', [
                'penulis_id' => $penulis->id,
                'judul' => 'Buku Lain dengan ISBN Sama',
                'isbn' => '9789793062792',
                'tahun_terbit' => 2010,
                'stok' => 5,
                'deskripsi' => 'Uji validasi ISBN unik',
            ]);

        $response->assertSessionHasErrors('isbn');
        $this->assertDatabaseCount('buku', 1);
    }
}