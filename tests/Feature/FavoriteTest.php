<?php

namespace Tests\Feature;

use App\Models\Kafe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_toggle_favorite(): void
    {
        $user = User::factory()->create();
        $kafe = Kafe::create(['name' => 'Kopi Nalar', 'category' => 'Outdoor', 'price_range' => 'Murah']);

        $this->actingAs($user)
            ->from('/kafe/'.$kafe->id)
            ->post(route('kafe.favorite', $kafe))
            ->assertRedirect('/kafe/'.$kafe->id)
            ->assertSessionHas('status', 'Kafe ditambahkan ke favorit.');

        $this->assertDatabaseHas('favorites', ['user_id' => $user->id, 'kafe_id' => $kafe->id]);
        $this->assertTrue($kafe->isFavoritedBy($user));
        $this->assertTrue($user->favorites()->whereKey($kafe->id)->exists());

        $this->actingAs($user)
            ->post(route('kafe.favorite', $kafe))
            ->assertSessionHas('status', 'Kafe dihapus dari favorit.');

        $this->assertDatabaseMissing('favorites', ['user_id' => $user->id, 'kafe_id' => $kafe->id]);
        $this->assertFalse($kafe->isFavoritedBy($user));
    }

    public function test_guest_cannot_toggle_favorite(): void
    {
        $kafe = Kafe::create(['name' => 'Kopi Nalar']);

        $this->post(route('kafe.favorite', $kafe))->assertRedirect(route('login'));
        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_user_dashboard_lists_and_filters_own_favorites(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $outdoor = Kafe::create(['name' => 'Kopi Nalar', 'category' => 'Outdoor', 'price_range' => 'Murah', 'area' => 'Depok, Sleman']);
        $tenang = Kafe::create(['name' => 'Halaman Teduh', 'category' => 'Tenang', 'price_range' => 'Sedang', 'area' => 'Mlati, Sleman']);
        $user->favorites()->attach([$outdoor->id, $tenang->id]);
        $other->favorites()->attach($outdoor->id);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Kopi Nalar')
            ->assertSee('Halaman Teduh')
            ->assertSee('2 Kafe Favorit');

        $this->actingAs($user)
            ->get('/dashboard?q=Mlati')
            ->assertOk()
            ->assertSee('Halaman Teduh')
            ->assertDontSee('Kopi Nalar');

        $this->actingAs($user)
            ->get('/dashboard?category=Outdoor')
            ->assertOk()
            ->assertSee('Kopi Nalar')
            ->assertDontSee('Halaman Teduh');
    }

    public function test_category_filter_lists_all_categories_and_keeps_selection(): void
    {
        $user = User::factory()->create();
        Kafe::create(['name' => 'Kopi Nalar', 'category' => 'Outdoor']);
        Kafe::create(['name' => 'Ruang Kerja', 'category' => 'Co-Working']);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('<option value="">Semua</option>', false)
            ->assertSee('value="Outdoor"', false)
            ->assertSee('value="Co-Working"', false);

        $this->actingAs($user)
            ->get('/dashboard?q=Kopi&category=Co-Working')
            ->assertOk()
            ->assertSee('onchange="this.form.submit()"', false)
            ->assertSee('value="Co-Working" selected', false)
            ->assertSee('value="Kopi"', false);
    }

    public function test_category_filter_narrows_favorites_and_reports_filtered_count(): void
    {
        $user = User::factory()->create();
        $outdoor = Kafe::create(['name' => 'Kopi Nalar', 'category' => 'Outdoor', 'area' => 'Depok']);
        $tenang = Kafe::create(['name' => 'Halaman Teduh', 'category' => 'Tenang', 'area' => 'Mlati']);
        $user->favorites()->attach([$outdoor->id, $tenang->id]);

        $this->actingAs($user)
            ->get('/dashboard?category=Tenang')
            ->assertOk()
            ->assertSee('Halaman Teduh')
            ->assertDontSee('Kopi Nalar')
            ->assertSee('1</span> hasil dari', false)
            ->assertSee('2</span> kafe favorit', false);
    }

    public function test_empty_favorites_dashboard_shows_friendly_empty_state(): void
    {
        $user = User::factory()->create(['name' => 'Budi']);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Halo, Budi!')
            ->assertSee('Belum ada kafe favorit. Jelajahi direktori');
    }

    public function test_favorite_button_only_shown_to_authenticated_user(): void
    {
        $kafe = Kafe::create(['name' => 'Kopi Nalar']);
        $user = User::factory()->create();

        $this->get('/kafe/'.$kafe->id)->assertOk()->assertDontSee(route('kafe.favorite', $kafe));

        $this->actingAs($user)
            ->get('/kafe/'.$kafe->id)
            ->assertOk()
            ->assertSee(route('kafe.favorite', $kafe))
            ->assertSee('Simpan ke Favorit');

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee(route('kafe.favorite', $kafe));
    }
}
