<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Obat;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_dapat_menjalankan_crud_kategori_dengan_id_otomatis(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');

        $this->actingAs($admin)->get(route('kategori.index'))
            ->assertOk()
            ->assertSee('Data Kategori');
        $this->actingAs($admin)->get(route('kategori.create'))->assertOk();
        $this->actingAs($admin)->post(route('kategori.store'), ['nama_kategori' => 'Herbal'])
            ->assertRedirect(route('kategori.index'));

        $kategori = Kategori::where('nama_kategori', 'Herbal')->firstOrFail();
        $this->assertIsInt($kategori->id_kategori);
        $this->assertGreaterThan(0, $kategori->id_kategori);

        $this->actingAs($admin)->get(route('kategori.edit', $kategori))->assertOk();
        $this->actingAs($admin)->put(route('kategori.update', $kategori), ['nama_kategori' => 'Herbal Modern'])
            ->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', [
            'id_kategori' => $kategori->id_kategori,
            'nama_kategori' => 'Herbal Modern',
            'jenis_kategori' => 'obat',
        ]);

        $this->actingAs($admin)->delete(route('kategori.destroy', $kategori))
            ->assertRedirect(route('kategori.index'));
        $this->assertDatabaseMissing('kategori', ['id_kategori' => $kategori->id_kategori]);
    }

    public function test_kategori_yang_digunakan_obat_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::create(['nama_kategori' => 'Obat Bebas']);
        Obat::create([
            'kode_obat' => 'OBT001',
            'nama_obat' => 'Paracetamol',
            'kategori_id' => $kategori->id_kategori,
            'satuan' => 'Strip',
        ]);

        $this->actingAs($admin)->delete(route('kategori.destroy', $kategori))
            ->assertRedirect(route('kategori.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kategori', ['id_kategori' => $kategori->id_kategori]);
    }

    public function test_kategori_yang_direferensikan_produk_terhapus_tidak_dapat_dihapus(): void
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

        $this->actingAs($admin)->delete(route('kategori.destroy', $kategori))
            ->assertRedirect(route('kategori.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kategori', ['id_kategori' => $kategori->id_kategori]);
    }

    public function test_kasir_dapat_melihat_kategori_tetapi_tidak_dapat_mengelola(): void
    {
        $kategori = Kategori::create(['nama_kategori' => 'Obat Bebas']);

        foreach (['kasir_apotek_a', 'kasir_apotek_b'] as $role) {
            $kasir = User::factory()->create()->assignRole($role);

            // Bisa akses dan lihat kategori
            $this->actingAs($kasir)->get(route('kategori.index'))
                ->assertOk()
                ->assertSee('Data Kategori')
                ->assertSee('Obat Bebas')
                ->assertDontSee('Tambah Kategori')
                ->assertDontSee(route('kategori.create'))
                ->assertDontSee(route('kategori.edit', $kategori));

            // Tidak bisa tambah atau ubah kategori
            $this->actingAs($kasir)->get(route('kategori.create'))->assertForbidden();
            $this->actingAs($kasir)->post(route('kategori.store'), ['nama_kategori' => 'Terlarang'])->assertForbidden();
            $this->actingAs($kasir)->get(route('kategori.edit', $kategori))->assertForbidden();
            $this->actingAs($kasir)->put(route('kategori.update', $kategori), ['nama_kategori' => 'Ubah Terlarang'])->assertForbidden();
            $this->actingAs($kasir)->delete(route('kategori.destroy', $kategori))->assertForbidden();
        }
    }

    public function test_admin_dapat_mengelola_kategori_generik_non_obat(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::where('nama_kategori', 'Non-Obat')->firstOrFail();

        $this->actingAs($admin)->put(route('kategori.update', $kategori), [
            'nama_kategori' => 'Non-Obat',
            'jenis_kategori' => 'non_obat',
        ])->assertRedirect(route('kategori.index'));

        $kategori->refresh();
        $this->assertSame('non_obat', $kategori->jenis_kategori);

        $this->actingAs($admin)->get(route('kategori.index'))
            ->assertOk()
            ->assertSee('Non-Obat')
            ->assertSee('Kelompok')
            ->assertSee('Jumlah Produk');
    }

    public function test_admin_tidak_dapat_mengubah_kelompok_kategori_jika_produk_tidak_cocok(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::where('nama_kategori', 'Non-Obat')->firstOrFail();
        Obat::create([
            'kode_obat' => 'MNM001',
            'nama_obat' => 'Air Mineral',
            'jenis_produk' => 'minuman',
            'kategori_id' => $kategori->id_kategori,
            'satuan' => 'Botol',
        ]);

        $this->actingAs($admin)->put(route('kategori.update', $kategori), [
            'nama_kategori' => 'Minuman',
            'jenis_kategori' => 'obat',
        ])->assertSessionHasErrors('jenis_kategori');

        $this->assertDatabaseHas('kategori', [
            'id_kategori' => $kategori->id_kategori,
            'nama_kategori' => 'Non-Obat',
            'jenis_kategori' => 'non_obat',
        ]);
    }

    public function test_seeder_kategori_dan_produk_aman_dijalankan_berulang(): void
    {
        $this->seed(\Database\Seeders\KategoriSeeder::class);
        $this->seed(\Database\Seeders\ObatSeeder::class);
        $this->seed(\Database\Seeders\KategoriSeeder::class);
        $this->seed(\Database\Seeders\ObatSeeder::class);

        $this->assertSame(1, Kategori::where('jenis_kategori', 'non_obat')->count());
        $this->assertSame(15, Obat::count());
        $this->assertDatabaseHas('obat', ['jenis_produk' => 'obat']);
        $this->assertDatabaseHas('obat', ['jenis_produk' => 'makanan']);
        $this->assertDatabaseHas('obat', ['jenis_produk' => 'minuman']);
        $this->assertDatabaseHas('obat', ['jenis_produk' => 'non_obat']);
    }
}
