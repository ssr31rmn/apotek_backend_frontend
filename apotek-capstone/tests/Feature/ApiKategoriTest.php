<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Obat;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiKategoriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_dapat_menjalankan_crud_kategori_melalui_api(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');

        $response = $this->actingAs($admin, 'web')->postJson('/api/kategori', [
            'nama_kategori' => 'Herbal',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_kategori', 'Herbal')
            ->assertJsonPath('data.jenis_kategori', 'obat')
            ->assertJsonPath('data.produk_count', 0)
            ->assertJsonPath('data.obat_count', 0);

        $kategori = Kategori::where('nama_kategori', 'Herbal')->firstOrFail();

        $this->actingAs($admin, 'web')->getJson('/api/kategori')
            ->assertOk()
            ->assertJsonPath('data.0.nama_kategori', 'Herbal');

        $this->actingAs($admin, 'web')->putJson('/api/kategori/' . $kategori->id_kategori, [
            'nama_kategori' => 'Herbal Modern',
        ])->assertOk()->assertJsonPath('data.nama_kategori', 'Herbal Modern');

        $this->actingAs($admin, 'web')->deleteJson('/api/kategori/' . $kategori->id_kategori)
            ->assertOk()->assertJsonPath('success', true);

        $this->assertDatabaseMissing('kategori', ['id_kategori' => $kategori->id_kategori]);
    }

    public function test_api_menolak_penghapusan_kategori_yang_digunakan_obat(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::create(['nama_kategori' => 'Obat Bebas']);
        Obat::create([
            'kode_obat' => 'OBT001',
            'nama_obat' => 'Paracetamol',
            'kategori_id' => $kategori->id_kategori,
            'apotek' => 'Apotek A',
            'satuan' => 'Strip',
        ]);

        $this->actingAs($admin, 'web')
            ->deleteJson('/api/kategori/' . $kategori->id_kategori)
            ->assertStatus(409)
            ->assertJsonPath('success', false);
    }

    public function test_api_menolak_penghapusan_kategori_yang_direferensikan_produk_terhapus(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::create(['nama_kategori' => 'Obat Bebas']);
        $produk = Obat::create([
            'kode_obat' => 'OBT001',
            'nama_obat' => 'Paracetamol',
            'kategori_id' => $kategori->id_kategori,
            'satuan' => 'Strip',
        ]);
        $produk->delete();

        $this->actingAs($admin, 'web')
            ->deleteJson('/api/kategori/' . $kategori->id_kategori)
            ->assertStatus(409);

        $this->assertDatabaseHas('kategori', ['id_kategori' => $kategori->id_kategori]);
    }

    public function test_api_kasir_dapat_melihat_kategori_tetapi_tidak_dapat_mengelola(): void
    {
        $kategori = Kategori::create(['nama_kategori' => 'Obat Bebas']);

        foreach (['kasir_apotek_a', 'kasir_apotek_b'] as $role) {
            $kasir = User::factory()->create()->assignRole($role);

            $this->actingAs($kasir, 'web')->getJson('/api/kategori')
                ->assertOk()
                ->assertJsonFragment(['nama_kategori' => 'Obat Bebas']);

            $this->actingAs($kasir, 'web')->postJson('/api/kategori', ['nama_kategori' => 'Terlarang'])->assertForbidden();
            $this->actingAs($kasir, 'web')->putJson('/api/kategori/' . $kategori->id_kategori, ['nama_kategori' => 'Ubah'])->assertForbidden();
            $this->actingAs($kasir, 'web')->deleteJson('/api/kategori/' . $kategori->id_kategori)->assertForbidden();
        }
    }

    public function test_api_kategori_menolak_nama_duplikat(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        Kategori::create(['nama_kategori' => 'Obat Bebas']);

        $this->actingAs($admin, 'web')
            ->postJson('/api/kategori', ['nama_kategori' => 'Obat Bebas'])
            ->assertUnprocessable()
            ->assertJsonPath('success', false);
    }

    public function test_admin_dapat_memperbarui_kategori_generik_non_obat(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::where('nama_kategori', 'Non-Obat')->firstOrFail();

        $this->actingAs($admin, 'web')->putJson('/api/kategori/' . $kategori->id_kategori, [
            'nama_kategori' => 'Non-Obat',
            'jenis_kategori' => 'non_obat',
        ])->assertOk()
            ->assertJsonPath('data.jenis_kategori', 'non_obat')
            ->assertJsonPath('data.nama_kategori', 'Non-Obat');
    }

    public function test_api_menolak_kelompok_non_obat_dengan_nama_lain(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');

        $this->actingAs($admin, 'web')->postJson('/api/kategori', [
            'nama_kategori' => 'Perlengkapan',
            'jenis_kategori' => 'non_obat',
        ])->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors('nama_kategori');
    }

    public function test_api_menolak_perubahan_kelompok_yang_bertentangan_dengan_produk(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::where('nama_kategori', 'Non-Obat')->firstOrFail();
        Obat::create([
            'kode_obat' => 'MKN001',
            'nama_obat' => 'Biskuit',
            'jenis_produk' => 'makanan',
            'kategori_id' => $kategori->id_kategori,
            'satuan' => 'Bungkus',
        ]);

        $this->actingAs($admin, 'web')
            ->putJson('/api/kategori/' . $kategori->id_kategori, [
                'nama_kategori' => 'Produk Umum',
                'jenis_kategori' => 'obat',
            ])->assertUnprocessable()
            ->assertJsonValidationErrors('jenis_kategori');
    }

    public function test_api_mengembalikan_jumlah_produk_dan_alias_obat_lama(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::create(['nama_kategori' => 'Obat Bebas']);
        Obat::create([
            'kode_obat' => 'OBT001',
            'nama_obat' => 'Paracetamol',
            'kategori_id' => $kategori->id_kategori,
            'satuan' => 'Strip',
        ]);

        $this->actingAs($admin, 'web')->getJson('/api/kategori')
            ->assertOk()
            ->assertJsonFragment([
                'id_kategori' => $kategori->id_kategori,
                'produk_count' => 1,
                'obat_count' => 1,
            ]);
    }
}
