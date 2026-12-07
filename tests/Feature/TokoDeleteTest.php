<?php

namespace Tests\Feature;

use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class TokoDeleteTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(string $code = 'ADMIN1'): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'admin_code' => $code,
        ]);
    }

    private function makeToko(User $admin, string $nama): Toko
    {
        return Toko::create([
            'admin_id' => $admin->id,
            'nama_toko' => $nama,
        ]);
    }

    public function test_admin_can_delete_their_own_store(): void
    {
        $admin = $this->makeAdmin();
        $toko = $this->makeToko($admin, 'Toko Saya');

        $this->actingAs($admin)
            ->delete('/admin/toko/'.$toko->id)
            ->assertRedirect('/admin/toko');

        $this->assertSoftDeleted('tokos', ['id' => $toko->id]);
    }

    public function test_admin_cannot_delete_another_admins_store(): void
    {
        $admin = $this->makeAdmin();
        $otherAdmin = $this->makeAdmin('ADMIN2');
        $toko = $this->makeToko($otherAdmin, 'Toko Asing');

        $this->actingAs($admin)
            ->delete('/admin/toko/'.$toko->id)
            ->assertForbidden();

        $this->assertDatabaseHas('tokos', [
            'id' => $toko->id,
            'deleted_at' => null,
        ]);
    }

    public function test_delete_policy_accepts_string_typed_admin_id(): void
    {
        $admin = $this->makeAdmin();

        // Sebagian driver database mengembalikan kolom bigint sebagai string.
        // Policy harus tetap mengizinkan admin menghapus tokonya sendiri.
        $toko = new Toko(['admin_id' => (string) $admin->id]);

        $this->assertTrue(Gate::forUser($admin)->allows('delete', $toko));
    }
}
