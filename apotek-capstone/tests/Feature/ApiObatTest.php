<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Obat;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiObatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_api_mengembalikan_obat_sesuai_apotek_user(): void
    {
        $user = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::create(['nama_kategori' => 'Obat Bebas']);
        Obat::create(['kode_obat' => 'A01', 'nama_obat' => 'Obat A', 'apotek' => 'Apotek A', 'kategori_id' => $kategori->id_kategori, 'satuan' => 'Strip']);
        Obat::create(['kode_obat' => 'B01', 'nama_obat' => 'Obat B', 'apotek' => 'Apotek B', 'satuan' => 'Strip']);

        $this->actingAs($user, 'web')
            ->getJson('/api/obat')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.kode_obat', 'A01')
            ->assertJsonPath('data.0.kategori.nama', 'Obat Bebas')
            ->assertJsonMissing(['kode_obat' => 'B01']);
    }

    public function test_api_mendukung_search_filter_sort_dan_pagination(): void
    {
        $user = User::factory()->create()->assignRole('admin_apotek_a');
        Obat::create(['kode_obat' => 'B01', 'nama_obat' => 'Vitamin B', 'apotek' => 'Apotek A', 'satuan' => 'Botol']);
        Obat::create(['kode_obat' => 'A01', 'nama_obat' => 'Vitamin A', 'apotek' => 'Apotek A', 'satuan' => 'Strip']);

        $this->actingAs($user, 'web')
            ->getJson('/api/obat?search=Vitamin&sort_by=nama&direction=asc')
            ->assertOk()
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.sort', 'nama')
            ->assertJsonPath('data.0.kode_obat', 'A01');
    }

    public function test_api_dapat_memfilter_produk_aktif_dan_nonaktif(): void
    {
        $user = User::factory()->create()->assignRole('admin_apotek_a');
        Obat::create([
            'kode_obat' => 'ACTIVE01',
            'nama_obat' => 'Produk Aktif',
            'apotek' => 'Apotek A',
            'satuan' => 'Pcs',
            'status_aktif' => true,
        ]);
        Obat::create([
            'kode_obat' => 'INACTIVE01',
            'nama_obat' => 'Produk Nonaktif',
            'apotek' => 'Apotek A',
            'satuan' => 'Pcs',
            'status_aktif' => false,
        ]);

        $this->actingAs($user, 'web')
            ->getJson('/api/obat?status_aktif=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.kode_obat', 'ACTIVE01');

        $this->actingAs($user, 'web')
            ->getJson('/api/obat?status_aktif=0')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.kode_obat', 'INACTIVE01');
    }

    public function test_api_mendukung_crud_produk_non_obat_dan_response_field_baru(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::where('jenis_kategori', 'non_obat')->firstOrFail();
        $payload = [
            'kode_obat' => 'FOOD001',
            'nama_obat' => 'Biskuit Gandum',
            'jenis_produk' => 'makanan',
            'barcode' => '8991000000001',
            'merek' => 'Sehat',
            'status_aktif' => true,
            'kategori_id' => $kategori->id_kategori,
            'satuan' => 'Bungkus',
            'harga_beli' => 4000,
            'harga_jual' => 6000,
            'stok' => 20,
            'stok_minimum' => 3,
        ];

        $response = $this->actingAs($admin, 'web')->postJson('/api/obat', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.kode_obat', 'FOOD001')
            ->assertJsonPath('data.nama_obat', 'Biskuit Gandum')
            ->assertJsonPath('data.jenis_produk', 'makanan')
            ->assertJsonPath('data.barcode', '8991000000001')
            ->assertJsonPath('data.merek', 'Sehat')
            ->assertJsonPath('data.status_aktif', true)
            ->assertJsonPath('data.kategori.jenis_kategori', 'non_obat');

        $this->assertDatabaseHas('obat', [
            'id' => $response->json('data.id'),
            'apotek' => 'Apotek A',
            'jenis_produk' => 'makanan',
            'status_aktif' => true,
        ]);

        foreach (['minuman', 'non_obat'] as $index => $jenisProduk) {
            $this->actingAs($admin, 'web')->postJson('/api/obat', array_merge($payload, [
                'kode_obat' => 'NONMED00'.$index,
                'nama_obat' => 'Produk '.$jenisProduk,
                'jenis_produk' => $jenisProduk,
                'barcode' => '899100000001'.$index,
            ]))->assertCreated()
                ->assertJsonPath('data.jenis_produk', $jenisProduk);
        }
    }

    public function test_api_crud_berhasil_untuk_makanan_minuman_dan_non_obat(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::where('jenis_kategori', 'non_obat')->firstOrFail();

        foreach (['makanan', 'minuman', 'non_obat'] as $index => $jenisProduk) {
            $payload = [
                'kode_obat' => 'TYPE'.$index.'001',
                'nama_obat' => 'Produk '.$jenisProduk,
                'jenis_produk' => $jenisProduk,
                'kategori_id' => $kategori->id_kategori,
                'satuan' => 'Pcs',
                'harga_beli' => 1000,
                'harga_jual' => 1500,
                'stok' => 10,
                'stok_minimum' => 2,
            ];

            $created = $this->actingAs($admin, 'web')->postJson('/api/obat', $payload)
                ->assertCreated()
                ->assertJsonPath('data.jenis_produk', $jenisProduk);
            $id = $created->json('data.id');

            $this->actingAs($admin, 'web')->getJson('/api/obat/'.$id)
                ->assertOk()
                ->assertJsonPath('data.nama_obat', 'Produk '.$jenisProduk);

            $this->actingAs($admin, 'web')->putJson('/api/obat/'.$id, array_merge($payload, [
                'nama_obat' => 'Produk '.$jenisProduk.' Diperbarui',
            ]))->assertOk()
                ->assertJsonPath('data.nama_obat', 'Produk '.$jenisProduk.' Diperbarui');

            $this->actingAs($admin, 'web')->deleteJson('/api/obat/'.$id)
                ->assertOk();
            $this->assertSoftDeleted('obat', ['id' => $id]);
        }
    }

    public function test_api_menolak_nama_kode_kosong_dan_kode_produk_duplikat_global(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        Obat::create([
            'kode_obat' => 'GLOBAL001',
            'nama_obat' => 'Produk Apotek B',
            'apotek' => 'Apotek B',
            'satuan' => 'Unit',
        ]);
        $payload = [
            'kode_obat' => '',
            'nama_obat' => '',
            'satuan' => 'Unit',
            'harga_beli' => 1000,
            'harga_jual' => 1500,
            'stok' => 1,
            'stok_minimum' => 0,
        ];

        $this->actingAs($admin, 'web')->postJson('/api/obat', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['kode_obat', 'nama_obat']);

        $this->actingAs($admin, 'web')->postJson('/api/obat', array_merge($payload, [
            'kode_obat' => 'GLOBAL001',
            'nama_obat' => 'Produk Apotek A',
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('kode_obat');
    }

    public function test_api_menolak_kategori_yang_tidak_sesuai_dan_barcode_duplikat_global(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategoriObat = Kategori::create(['nama_kategori' => 'Vitamin']);
        $kategoriNonObat = Kategori::where('jenis_kategori', 'non_obat')->firstOrFail();
        Obat::create([
            'kode_obat' => 'REMOTE001',
            'nama_obat' => 'Produk apotek lain',
            'apotek' => 'Apotek B',
            'satuan' => 'Unit',
            'barcode' => '8991000000002',
        ]);

        $basePayload = [
            'kode_obat' => 'NEW001',
            'nama_obat' => 'Produk makanan',
            'jenis_produk' => 'makanan',
            'kategori_id' => $kategoriNonObat->id_kategori,
            'satuan' => 'Bungkus',
            'harga_beli' => 4000,
            'harga_jual' => 6000,
            'stok' => 10,
            'stok_minimum' => 2,
        ];

        $this->actingAs($admin, 'web')->postJson('/api/obat', array_merge($basePayload, [
            'kategori_id' => null,
        ]))->assertUnprocessable()->assertJsonValidationErrors('kategori_id');

        $this->actingAs($admin, 'web')->postJson('/api/obat', $basePayload + [
            'barcode' => '8991000000002',
        ])->assertUnprocessable()->assertJsonValidationErrors('barcode');

        $this->actingAs($admin, 'web')->postJson('/api/obat', array_merge($basePayload, [
            'kode_obat' => 'NEW002',
            'kategori_id' => $kategoriObat->id_kategori,
            'barcode' => '8991000000003',
        ]))->assertUnprocessable()->assertJsonValidationErrors('kategori_id');
    }

    public function test_api_mengharuskan_kategori_pengganti_saat_jenis_produk_berubah_kelompok(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategoriObat = Kategori::create(['nama_kategori' => 'Vitamin']);
        $kategoriNonObat = Kategori::where('jenis_kategori', 'non_obat')->firstOrFail();
        $obat = Obat::create([
            'kode_obat' => 'SWITCH001',
            'nama_obat' => 'Vitamin',
            'apotek' => 'Apotek A',
            'kategori_id' => $kategoriObat->id_kategori,
            'satuan' => 'Botol',
        ]);
        $payload = [
            'kode_obat' => 'SWITCH001',
            'nama_obat' => 'Vitamin',
            'jenis_produk' => 'makanan',
            'satuan' => 'Bungkus',
            'harga_beli' => 1000,
            'harga_jual' => 1500,
            'stok' => 10,
            'stok_minimum' => 2,
        ];

        $this->actingAs($admin, 'web')->putJson('/api/obat/'.$obat->id, $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('kategori_id');

        $this->actingAs($admin, 'web')->putJson('/api/obat/'.$obat->id, $payload + [
            'kategori_id' => $kategoriNonObat->id_kategori,
        ])->assertOk()
            ->assertJsonPath('data.jenis_produk', 'makanan')
            ->assertJsonPath('data.kategori.jenis_kategori', 'non_obat');
    }

    public function test_api_search_produk_mencakup_barcode_dan_merek_serta_filter_jenis(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        Obat::create([
            'kode_obat' => 'DRINK001',
            'nama_obat' => 'Jus Apel',
            'jenis_produk' => 'minuman',
            'barcode' => '8991000000004',
            'merek' => 'Buah Segar',
            'apotek' => 'Apotek A',
            'satuan' => 'Botol',
        ]);
        Obat::create([
            'kode_obat' => 'OTHER001',
            'nama_obat' => 'Teh',
            'jenis_produk' => 'minuman',
            'merek' => 'Lain',
            'apotek' => 'Apotek A',
            'satuan' => 'Botol',
        ]);

        $this->actingAs($admin, 'web')
            ->getJson('/api/obat?search=Buah%20Segar&jenis_produk=minuman')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.kode_obat', 'DRINK001');

        $this->actingAs($admin, 'web')
            ->getJson('/api/obat?search=8991000000004')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.barcode', '8991000000004');
    }

    public function test_api_detail_obat_lintas_apotek_tidak_dapat_diakses(): void
    {
        $user = User::factory()->create()->assignRole('admin_apotek_a');
        $obat = Obat::create(['kode_obat' => 'B01', 'nama_obat' => 'Obat B', 'apotek' => 'Apotek B', 'satuan' => 'Strip']);

        $this->actingAs($user, 'web')
            ->getJson('/api/obat/'.$obat->id)
            ->assertNotFound();
    }

    public function test_admin_apotek_a_tidak_dapat_mengubah_atau_menghapus_produk_apotek_b(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $obat = Obat::create([
            'kode_obat' => 'B01',
            'nama_obat' => 'Produk Apotek B',
            'apotek' => 'Apotek B',
            'satuan' => 'Unit',
        ]);

        $this->actingAs($admin, 'web')->putJson('/api/obat/'.$obat->id, [
            'nama_obat' => 'Produk Diubah',
        ])->assertNotFound();
        $this->actingAs($admin, 'web')->deleteJson('/api/obat/'.$obat->id)
            ->assertNotFound();

        $this->assertDatabaseHas('obat', [
            'id' => $obat->id,
            'nama_obat' => 'Produk Apotek B',
            'apotek' => 'Apotek B',
            'deleted_at' => null,
        ]);
    }

    public function test_api_admin_dapat_menjalankan_crud_obat(): void
    {
        $admin = User::factory()->create()->assignRole('admin_apotek_a');
        $kategori = Kategori::create(['nama_kategori' => 'Vitamin']);

        $payload = [
            'kode_obat' => 'OBT999',
            'nama_obat' => 'Obat API Test',
            'kategori_id' => $kategori->id_kategori,
            'satuan' => 'Botol',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 25,
            'stok_minimum' => 5,
            'tanggal_kadaluarsa' => '2028-12-31',
            'keterangan' => 'Pengujian API',
        ];

        // Create
        $response = $this->actingAs($admin, 'web')->postJson('/api/obat', $payload);
        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.kode_obat', 'OBT999')
            ->assertJsonPath('data.nama_obat', 'Obat API Test')
            ->assertJsonPath('data.jenis_produk', 'obat')
            ->assertJsonPath('data.status_aktif', true);

        $obatId = $response->json('data.id');
        $this->assertDatabaseHas('obat', ['id' => $obatId, 'kode_obat' => 'OBT999', 'apotek' => 'Apotek A']);

        // Update
        $this->actingAs($admin, 'web')->putJson('/api/obat/'.$obatId, [
            'nama_obat' => 'Obat API Diperbarui',
        ] + $payload)->assertOk()
            ->assertJsonPath('data.nama_obat', 'Obat API Diperbarui');

        $this->assertDatabaseHas('obat', ['id' => $obatId, 'nama_obat' => 'Obat API Diperbarui']);

        // Delete
        $this->actingAs($admin, 'web')->deleteJson('/api/obat/'.$obatId)
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('obat', ['id' => $obatId]);
    }

    public function test_api_kasir_tidak_dapat_mengelola_obat(): void
    {
        $kasir = User::factory()->create()->assignRole('kasir_apotek_a');
        $obat = Obat::create(['kode_obat' => 'OBT001', 'nama_obat' => 'Obat A', 'apotek' => 'Apotek A', 'satuan' => 'Strip']);

        $this->actingAs($kasir, 'web')->postJson('/api/obat', ['kode_obat' => 'TEST'])->assertForbidden();
        $this->actingAs($kasir, 'web')->putJson('/api/obat/'.$obat->id, ['nama_obat' => 'TEST'])->assertForbidden();
        $this->actingAs($kasir, 'web')->deleteJson('/api/obat/'.$obat->id)->assertForbidden();
    }

    public function test_api_obat_menolak_user_tanpa_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->getJson('/api/obat')
            ->assertForbidden();
    }
}
