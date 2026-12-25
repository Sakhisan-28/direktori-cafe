<?php

namespace Tests\Feature;

use App\Models\Kafe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_users_list_without_email(): void
    {
        $admin = User::factory()->create(['name' => 'Admin Kafe', 'email' => 'rahasia-admin@example.com', 'role' => 'admin']);
        $user = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'rahasia-budi@example.com', 'role' => 'user']);
        $kafe = Kafe::create(['name' => 'Kopi Nalar']);
        $user->favorites()->attach($kafe->id);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Daftar Pengguna')
            ->assertSee('Admin Kafe')
            ->assertSee('Budi Santoso')
            ->assertSee('Admin')
            ->assertSee('User')
            ->assertDontSee('rahasia-budi@example.com')
            ->assertDontSee('rahasia-admin@example.com');
    }

    public function test_search_matches_name_only(): void
    {
        $admin = User::factory()->create(['name' => 'Admin Kafe', 'role' => 'admin']);
        User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'role' => 'user']);
        User::factory()->create(['name' => 'Siti Aminah', 'email' => 'siti@example.com', 'role' => 'user']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah')
            ->assertDontSee('budi@example.com');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'budi@example.com']))
            ->assertOk()
            ->assertSee('Pengguna tidak ditemukan');
    }

    public function test_regular_user_cannot_access_admin_users_list(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_guest_is_redirected_from_admin_users_list(): void
    {
        $this->get('/admin/users')->assertRedirect(route('login'));
    }
}
