<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirTransaksiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function kasir(): User
    {
        return User::factory()->create()->assignRole('kasir_apotek_a');
    }

    private function obat(int $stok = 5): Obat
    {
        return $this->produk('OBT-TEST', 'Obat Uji', 'obat', $stok);
    }

    private function produk(string $kode, string $nama, string $jenis, int $stok = 5): Obat
    {
        return Obat::create([
            'kode_obat' => $kode,
            'nama_obat' => $nama,
            'jenis_produk' => $jenis,
            'apotek' => 'Apotek A',
            'satuan' => 'Strip',
            'harga_beli' => 4000,
            'harga_jual' => 6500,
            'stok' => $stok,
            'stok_minimum' => 1,
        ]);
    }

    public function test_katalog_kasir_menyaring_produk_aktif_berdasarkan_jenis_dan_mencari_barcode_merek(): void
    {
        $obat = $this->obat();
        $makanan = $this->produk('MKN-TEST', 'Biskuit Uji', 'makanan');
        $makanan->update([
            'barcode' => '8990000000001',
            'merek' => 'Merek Biskuit',
        ]);
        $obat->update(['status_aktif' => false]);

        $this->actingAs($this->kasir())
            ->get(route('kasir.transaksi'))
            ->assertOk()
            ->assertSeeText('Biskuit Uji')
            ->assertDontSeeText('Obat Uji');

        $this->get(route('kasir.transaksi', [
            'q' => '8990000000001',
            'jenis_produk' => 'makanan',
        ]))
            ->assertOk()
            ->assertSeeText('Biskuit Uji')
            ->assertDontSeeText('Obat Uji');
    }

    public function test_checkout_menolak_produk_yang_dinonaktifkan_setelah_ditambahkan(): void
    {
        $kasir = $this->kasir();
        $obat = $this->obat();

        $this->actingAs($kasir)
            ->post(route('kasir.keranjang.add'), ['obat_id' => $obat->id, 'jumlah' => 2])
            ->assertRedirect();

        $obat->update(['status_aktif' => false]);

        $this->post(route('kasir.checkout'))
            ->assertSessionHasErrors('keranjang');

        $this->assertSame(5, $obat->fresh()->stok);
        $this->assertSame(0, Penjualan::count());
        $this->assertSame([$obat->id => 2], session('kasir.cart'));
    }

    public function test_checkout_mendukung_keranjang_campuran_obat_dan_makanan(): void
    {
        $kasir = $this->kasir();
        $obat = $this->obat();
        $makanan = $this->produk('MKN-TEST', 'Biskuit Uji', 'makanan');
        $makanan->update(['harga_jual' => 7500]);

        $this->actingAs($kasir)
            ->post(route('kasir.keranjang.add'), ['obat_id' => $obat->id, 'jumlah' => 2])
            ->assertRedirect();
        $this->post(route('kasir.keranjang.add'), ['obat_id' => $makanan->id, 'jumlah' => 1])
            ->assertRedirect();
        $this->post(route('kasir.checkout'))->assertRedirect(route('kasir.keranjang'));

        $this->assertSame(3, $obat->fresh()->stok);
        $this->assertSame(4, $makanan->fresh()->stok);
        $this->assertDatabaseHas('detail_penjualan', [
            'obat_id' => $obat->id,
            'nama_produk' => 'Obat Uji',
            'kode_produk' => 'OBT-TEST',
            'satuan' => 'Strip',
        ]);
        $this->assertDatabaseHas('detail_penjualan', [
            'obat_id' => $makanan->id,
            'nama_produk' => 'Biskuit Uji',
            'kode_produk' => 'MKN-TEST',
            'satuan' => 'Strip',
        ]);
        $this->assertDatabaseHas('penjualan', [
            'user_id' => $kasir->id,
            'total' => '20500.00',
        ]);
    }

    public function test_checkout_mencatat_penjualan_dan_mengurangi_stok(): void
    {
        $kasir = $this->kasir();
        $obat = $this->obat();

        $this->actingAs($kasir)
            ->post(route('kasir.keranjang.add'), ['obat_id' => $obat->id, 'jumlah' => 2])
            ->assertSessionHasNoErrors();

        $this->post(route('kasir.checkout'))->assertRedirect(route('kasir.keranjang'));

        $this->assertSame(3, $obat->fresh()->stok);
        $this->assertDatabaseHas('penjualan', [
            'user_id' => $kasir->id,
            'total' => '13000.00',
        ]);
        $this->assertDatabaseHas('detail_penjualan', [
            'obat_id' => $obat->id,
            'jumlah' => 2,
            'subtotal' => '13000.00',
            'nama_produk' => 'Obat Uji',
            'kode_produk' => 'OBT-TEST',
            'satuan' => 'Strip',
        ]);
        $this->assertSame(1, Penjualan::count());
        $this->assertFalse(session()->has('kasir.cart'));
    }

    public function test_checkout_ditolak_jika_stok_tidak_mencukupi_dan_tidak_mengubah_stok(): void
    {
        $kasir = $this->kasir();
        $obat = $this->obat(1);

        $this->actingAs($kasir)
            ->withSession(['kasir.cart' => [$obat->id => 2]])
            ->post(route('kasir.checkout'))
            ->assertSessionHasErrors('keranjang');

        $this->assertSame(1, $obat->fresh()->stok);
        $this->assertSame(0, Penjualan::count());
    }

    public function test_keranjang_bisa_dibuka_dan_item_ditambahkan(): void
    {
        $obat = $this->obat();

        $this->actingAs($this->kasir())
            ->get(route('kasir.keranjang'))
            ->assertOk()
            ->assertSee('Keranjang masih kosong');

        $this->post(route('kasir.keranjang.add'), ['obat_id' => $obat->id])
            ->assertRedirect();

        $this->get(route('kasir.keranjang'))
            ->assertOk()
            ->assertSee('Obat Uji')
            ->assertSee('Rp 6.500');
    }

    public function test_sisa_stok_di_daftar_obat_dikurangi_jumlah_yang_sudah_di_keranjang(): void
    {
        $obat = $this->obat(5);
        $kasir = $this->kasir();

        $this->actingAs($kasir)
            ->post(route('kasir.keranjang.add'), ['obat_id' => $obat->id, 'jumlah' => 2])
            ->assertRedirect();

        $this->get(route('kasir.transaksi'))
            ->assertOk()
            ->assertSeeText('Di keranjang 2')
            ->assertSeeText('Tersedia 3 Strip');

        $this->assertSame(5, $obat->fresh()->stok);
    }

    public function test_kasir_tidak_dapat_menambahkan_obat_dari_apotek_lain(): void
    {
        $obat = $this->obat();
        $obat->update([
            'kode_obat' => 'OBT-OTHER',
            'apotek' => 'Apotek B',
        ]);

        $this->actingAs($this->kasir())
            ->post(route('kasir.keranjang.add'), ['obat_id' => $obat->id])
            ->assertNotFound();

        $this->assertFalse(session()->has('kasir.cart'));
        $this->assertSame(5, $obat->fresh()->stok);
    }

    public function test_obat_yang_hilang_dari_cart_dibersihkan_dan_tidak_menyebabkan_error(): void
    {
        $kasir = $this->kasir();

        $this->actingAs($kasir)
            ->withSession(['kasir.cart' => [999999 => 2]])
            ->get(route('kasir.keranjang'))
            ->assertOk()
            ->assertSee('Keranjang masih kosong');

        $this->assertSame([], session('kasir.cart'));
    }
}
