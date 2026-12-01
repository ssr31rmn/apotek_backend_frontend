<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_api_dashboard_mengembalikan_statistik_dan_data_monitoring(): void
    {
        $user = User::factory()->create()->assignRole('admin_apotek_a');
        $user->update(['apotek' => 'Apotek A']);

        Obat::create([
            'kode_obat' => 'A01',
            'nama_obat' => 'Paracetamol',
            'apotek' => 'Apotek A',
            'satuan' => 'Strip',
            'stok' => 2,
            'stok_minimum' => 5,
            'tanggal_kadaluarsa' => now()->addDays(20),
        ]);
        Obat::create([
            'kode_obat' => 'A02',
            'nama_obat' => 'Biskuit',
            'jenis_produk' => 'makanan',
            'apotek' => 'Apotek A',
            'satuan' => 'Pcs',
            'stok' => 12,
            'stok_minimum' => 3,
        ]);
        Obat::create([
            'kode_obat' => 'B01',
            'nama_obat' => 'Minuman Apotek B',
            'jenis_produk' => 'minuman',
            'apotek' => 'Apotek B',
            'satuan' => 'Botol',
            'stok' => 0,
            'stok_minimum' => 4,
            'tanggal_kadaluarsa' => now()->addDays(10),
        ]);

        $penjualan = Penjualan::create([
            'no_faktur' => 'TRX-001',
            'user_id' => $user->id,
            'tanggal_penjualan' => now(),
            'total' => 50000,
        ]);

        $response = $this->actingAs($user, 'web')->getJson('/api/dashboard');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.stats.total_produk', 2)
            ->assertJsonPath('data.stats.total_obat', 2)
            ->assertJsonPath('data.stats.produk_per_jenis.obat', 1)
            ->assertJsonPath('data.stats.produk_per_jenis.makanan', 1)
            ->assertJsonPath('data.stats.produk_per_jenis.minuman', 0)
            ->assertJsonPath('data.stats.stok_menipis', 1)
            ->assertJsonPath('data.stats.stok_minimum_per_jenis.obat', 1)
            ->assertJsonPath('data.stats.stok_minimum_per_jenis.makanan', 0)
            ->assertJsonPath('data.stats.produk_kedaluwarsa_3_bulan', 1)
            ->assertJsonPath('data.stats.transaksi_hari_ini', 1)
            ->assertJsonPath('data.stats.penjualan_hari_ini', 50000)
            ->assertJsonPath('data.perlu_perhatian.obat_menipis.0.kode_obat', 'A01')
            ->assertJsonPath('data.perlu_perhatian.produk_menipis.0.jenis_produk', 'obat')
            ->assertJsonPath('data.perlu_perhatian.obat_kedaluwarsa.0.kode_obat', 'A01')
            ->assertJsonPath('data.transaksi_terbaru.0.no_faktur', 'TRX-001');
    }

    public function test_dashboard_web_menampilkan_ringkasan_produk_dan_kedaluwarsa(): void
    {
        $admin = User::factory()->create(['apotek' => 'Apotek A'])->assignRole('admin_apotek_a');
        Obat::create([
            'kode_obat' => 'MKN-A1',
            'nama_obat' => 'Biskuit Apotek A',
            'jenis_produk' => 'makanan',
            'apotek' => 'Apotek A',
            'satuan' => 'Pcs',
            'stok' => 0,
            'stok_minimum' => 4,
            'tanggal_kadaluarsa' => now()->addDays(20),
        ]);
        Obat::create([
            'kode_obat' => 'OBT-B1',
            'nama_obat' => 'Obat Apotek B',
            'apotek' => 'Apotek B',
            'satuan' => 'Strip',
            'stok' => 0,
            'stok_minimum' => 4,
            'tanggal_kadaluarsa' => now()->addDays(10),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Produk')
            ->assertSee('Stok Minimum per Jenis Produk')
            ->assertSee('Produk Mendekati Kedaluwarsa')
            ->assertSee('Biskuit Apotek A')
            ->assertDontSee('Obat Apotek B');
    }

    public function test_dashboard_admin_hanya_menghitung_pembelian_dari_apoteknya(): void
    {
        $adminA = User::factory()->create(['apotek' => 'Apotek A'])->assignRole('admin_apotek_a');
        $adminB = User::factory()->create(['apotek' => 'Apotek B'])->assignRole('admin_apotek_b');
        $supplierA = Supplier::create(['kode_supplier' => 'SUP-A', 'nama_supplier' => 'Supplier A']);
        $supplierB = Supplier::create(['kode_supplier' => 'SUP-B', 'nama_supplier' => 'Supplier B']);

        Pembelian::create([
            'no_faktur' => 'BUY-A',
            'supplier_id' => $supplierA->id,
            'user_id' => $adminA->id,
            'tanggal_pembelian' => now(),
            'total' => 15000,
        ]);
        Pembelian::create([
            'no_faktur' => 'BUY-B',
            'supplier_id' => $supplierB->id,
            'user_id' => $adminB->id,
            'tanggal_pembelian' => now(),
            'total' => 90000,
        ]);

        $this->actingAs($adminA)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalPembelianBulanIni', 15000)
            ->assertViewHas('pembelianTerbaru', function ($pembelian) {
                return $pembelian->pluck('no_faktur')->all() === ['BUY-A'];
            })
            ->assertSee('BUY-A')
            ->assertDontSee('BUY-B');
    }

    public function test_dashboard_kasir_meringkas_produk_dan_tidak_menampilkan_data_apotek_lain(): void
    {
        $kasir = User::factory()->create(['apotek' => 'Apotek A'])->assignRole('kasir_apotek_a');
        Obat::create([
            'kode_obat' => 'NOB-A1',
            'nama_obat' => 'Masker Apotek A',
            'jenis_produk' => 'non_obat',
            'apotek' => 'Apotek A',
            'satuan' => 'Pcs',
            'stok' => 1,
            'stok_minimum' => 5,
        ]);
        Obat::create([
            'kode_obat' => 'MKN-B1',
            'nama_obat' => 'Makanan Apotek B',
            'jenis_produk' => 'makanan',
            'apotek' => 'Apotek B',
            'satuan' => 'Pcs',
            'stok' => 0,
            'stok_minimum' => 5,
        ]);

        $this->actingAs($kasir)
            ->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Produk per Jenis')
            ->assertSee('Non-Obat')
            ->assertSee('Masker Apotek A')
            ->assertDontSee('Makanan Apotek B');
    }

    public function test_api_dashboard_dapat_diakses_oleh_kasir(): void
    {
        $kasir = User::factory()->create()->assignRole('kasir_apotek_a');

        $this->actingAs($kasir, 'web')
            ->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('success', true);
    }
}
