<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductSchemaMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_adds_product_defaults_category_type_and_nullable_sales_snapshots(): void
    {
        $nonObat = DB::table('kategori')->where('nama_kategori', 'Non-Obat')->first();

        $this->assertNotNull($nonObat);
        $this->assertSame('non_obat', $nonObat->jenis_kategori);

        $obatId = DB::table('obat')->insertGetId([
            'kode_obat' => 'OLD001',
            'nama_obat' => 'Produk lama',
            'satuan' => 'Unit',
        ]);
        $obat = DB::table('obat')->find($obatId);

        $this->assertSame('obat', $obat->jenis_produk);
        $this->assertSame(1, (int) $obat->status_aktif);
        $this->assertNull($obat->barcode);
        $this->assertNull($obat->merek);

        foreach (['nama_produk', 'kode_produk', 'satuan'] as $column) {
            $this->assertTrue(Schema::hasColumn('detail_penjualan', $column));
        }
    }

    public function test_barcode_can_be_null_but_must_be_unique_when_present(): void
    {
        DB::table('obat')->insert([
            ['kode_obat' => 'NULL001', 'nama_obat' => 'Produk tanpa barcode 1', 'satuan' => 'Unit'],
            ['kode_obat' => 'NULL002', 'nama_obat' => 'Produk tanpa barcode 2', 'satuan' => 'Unit'],
        ]);
        DB::table('obat')->insert([
            'kode_obat' => 'BAR001',
            'nama_obat' => 'Produk barcode',
            'satuan' => 'Unit',
            'barcode' => '1234567890123',
        ]);

        $this->expectException(QueryException::class);
        DB::table('obat')->insert([
            'kode_obat' => 'BAR002',
            'nama_obat' => 'Produk barcode duplikat',
            'satuan' => 'Unit',
            'barcode' => '1234567890123',
        ]);
    }

    public function test_rollback_and_rerun_preserve_existing_product_category_and_apply_defaults(): void
    {
        $categoryId = DB::table('kategori')->insertGetId([
            'nama_kategori' => 'Vitamin Legacy',
            'created_at' => now(),
            'updated_at' => now(),
        ], 'id_kategori');
        $obatId = DB::table('obat')->insertGetId([
            'kode_obat' => 'KEEP001',
            'nama_obat' => 'Vitamin lama',
            'kategori_id' => $categoryId,
            'satuan' => 'Botol',
        ]);

        $productMigration = require database_path('migrations/2026_11_30_190000_add_product_fields_to_obat_table.php');
        $categoryMigration = require database_path('migrations/2026_11_30_190100_add_category_type_and_non_obat_category.php');
        $snapshotMigration = require database_path('migrations/2026_11_30_190200_add_product_snapshots_to_detail_penjualan_table.php');

        $snapshotMigration->down();
        $categoryMigration->down();
        $productMigration->down();

        $this->assertFalse(Schema::hasColumn('obat', 'jenis_produk'));
        $this->assertFalse(Schema::hasColumn('kategori', 'jenis_kategori'));
        $this->assertFalse(Schema::hasColumn('detail_penjualan', 'nama_produk'));

        $productMigration->up();
        $categoryMigration->up();
        $snapshotMigration->up();

        $obat = DB::table('obat')->find($obatId);
        $category = DB::table('kategori')->where('id_kategori', $categoryId)->first();

        $this->assertSame('KEEP001', $obat->kode_obat);
        $this->assertSame($categoryId, (int) $obat->kategori_id);
        $this->assertSame('obat', $obat->jenis_produk);
        $this->assertSame(1, (int) $obat->status_aktif);
        $this->assertSame('Vitamin Legacy', $category->nama_kategori);
        $this->assertSame('obat', $category->jenis_kategori);
        $this->assertTrue(Schema::hasColumn('detail_penjualan', 'kode_produk'));
    }
}
