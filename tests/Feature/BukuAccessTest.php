<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Penulis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuAccessTest extends TestCase
{
    use RefreshDatabase;

    private function buatPenulis(): Penulis
    {
        return Penulis::create([
            'nama' => 'Andrea Hirata',
            'biografi' => 'Penulis novel Indonesia',
            'negara' => 'Indonesia',
        ]);
    }

    private function buatBuku(int $penulisId): Buku
    {
        return Buku::create([
            'penulis_id' => $penulisId,
            'judul' => 'Laskar Pelangi',
            'isbn' => '9789793062792',
            'tahun_terbit' => 2005,
            'stok' => 10,
            'deskripsi' => 'Novel karya Andrea Hirata',
        ]);
    }

    /**
     * Pengguna yang belum login tidak boleh mengakses CRUD buku.
     */
    public function test_guest_cannot_access_buku_management(): void
    {
        $response = $this->get('/buku');

        $response->assertRedirect('/login');
    }

    /**
     * Anggota tidak boleh mengakses halaman pengelolaan buku.
     */
    public function test_anggota_cannot_access_buku_management(): void
    {
        /** @var User $anggota */
        $anggota = User::factory()->create([
            'role' => 'anggota',
        ]);

        $response = $this->actingAs($anggota)->get('/buku');

        $response->assertForbidden();
    }

    /**
     * Anggota tidak boleh menambahkan data buku.
     */
    public function test_anggota_cannot_create_buku(): void
    {
        /** @var User $anggota */
        $anggota = User::factory()->create([
            'role' => 'anggota',
        ]);
        $penulis = $this->buatPenulis();

        $response = $this->actingAs($anggota)->post('/buku', [
            'penulis_id' => $penulis->id,
            'judul' => 'Laskar Pelangi',
            'isbn' => '9789793062792',
            'tahun_terbit' => 2005,
            'stok' => 10,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('buku', 0);
    }

    /**
     * Anggota tidak boleh mengubah data buku.
     */
    public function test_anggota_cannot_update_buku(): void
    {
        /** @var User $anggota */
        $anggota = User::factory()->create([
            'role' => 'anggota',
        ]);
        $penulis = $this->buatPenulis();
        $buku = $this->buatBuku($penulis->id);

        $response = $this->actingAs($anggota)->put("/buku/{$buku->id}", [
            'penulis_id' => $penulis->id,
            'judul' => 'Judul Diubah Anggota',
            'isbn' => '9789793062792',
            'tahun_terbit' => 2005,
            'stok' => 5,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('buku', [
            'id' => $buku->id,
            'judul' => 'Laskar Pelangi',
        ]);
    }

    /**
     * Anggota tidak boleh menghapus data buku.
     */
    public function test_anggota_cannot_delete_buku(): void
    {
        /** @var User $anggota */
        $anggota = User::factory()->create([
            'role' => 'anggota',
        ]);
        $penulis = $this->buatPenulis();
        $buku = $this->buatBuku($penulis->id);

        $response = $this->actingAs($anggota)->delete("/buku/{$buku->id}");

        $response->assertForbidden();
        $this->assertDatabaseHas('buku', [
            'id' => $buku->id,
        ]);
    }

    /**
     * Pustakawan dapat mengakses dashboard khusus pustakawan sesuai hak aksesnya.
     */
    public function test_pustakawan_can_access_pustakawan_dashboard(): void
    {
        /** @var User $pustakawan */
        $pustakawan = User::factory()->create([
            'role' => 'pustakawan',
        ]);

        $response = $this->actingAs($pustakawan)->get('/pustakawan/dashboard');

        $response->assertOk();
    }

    /**
     * Pustakawan dapat melewati middleware role,
     * dan validasi data buku berjalan.
     */
    public function test_pustakawan_book_creation_requires_valid_data(): void
    {
        /** @var User $pustakawan */
        $pustakawan = User::factory()->create([
            'role' => 'pustakawan',
        ]);

        $response = $this->actingAs($pustakawan)->post('/buku', []);

        $response->assertSessionHasErrors([
            'judul',
            'penulis_id',
            'isbn',
            'tahun_terbit',
            'stok',
        ]);
    }
}
