<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserScopeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_hanya_melihat_dan_mengubah_user_apotek_sendiri(): void
    {
        $adminA = User::where('email', 'admin.a@apotek.test')->firstOrFail();
        $adminB = User::where('email', 'admin.b@apotek.test')->firstOrFail();

        $this->actingAs($adminA)
            ->get(route('admin.user.index'))
            ->assertOk()
            ->assertSee('admin.a@apotek.test')
            ->assertDontSee('admin.b@apotek.test');

        $this->actingAs($adminA)
            ->get(route('admin.user.edit', $adminB))
            ->assertNotFound();

        $this->actingAs($adminA)
            ->put(route('admin.user.update', $adminB), [
                'name' => 'Diubah lintas apotek',
                'email' => 'admin.b@apotek.test',
                'apotek' => 'Apotek B',
                'jabatan' => 'admin',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('users', [
            'id' => $adminB->id,
            'name' => 'Administrator Apotek B',
        ]);
    }

    public function test_admin_baru_otomatis_dibatasi_ke_apotek_admin(): void
    {
        $adminA = User::where('email', 'admin.a@apotek.test')->firstOrFail();

        $response = $this->actingAs($adminA)->post(route('admin.user.store'), [
            'name' => 'Kasir Apotek A Baru',
            'alamat' => null,
            'kontak' => null,
            'email' => 'kasir-a-baru@apotek.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'apotek' => 'Apotek B',
            'jabatan' => 'kasir',
        ]);

        $response->assertRedirect(route('admin.user.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'kasir-a-baru@apotek.test',
            'apotek' => 'Apotek A',
        ]);
    }

    public function test_admin_terakhir_di_cabang_tidak_dapat_diturunkan_perannya(): void
    {
        $adminA = User::where('email', 'admin.a@apotek.test')->firstOrFail();

        $this->actingAs($adminA)
            ->from(route('admin.user.edit', $adminA))
            ->put(route('admin.user.update', $adminA), [
                'name' => $adminA->name,
                'alamat' => $adminA->alamat,
                'kontak' => $adminA->kontak,
                'email' => $adminA->email,
                'apotek' => 'Apotek A',
                'jabatan' => 'kasir',
            ])
            ->assertRedirect(route('admin.user.edit', $adminA))
            ->assertSessionHas('error', 'Admin terakhir apotek tidak dapat diturunkan perannya.');

        $this->assertTrue($adminA->fresh()->isAdmin());
    }
}
