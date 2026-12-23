<?php

namespace Tests\Feature;

use App\Models\Kafe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_with_empty_data(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Jumlah Kafe per Kategori');
    }

    public function test_dashboard_renders_chart_counts(): void
    {
        Kafe::create(['name' => 'A', 'category' => 'Outdoor', 'price_range' => 'Murah']);
        Kafe::create(['name' => 'B', 'category' => 'Outdoor', 'price_range' => 'Premium']);

        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('"data":[2,0,0,0,0]', false)
            ->assertSee('"data":[1,0,1]', false);
    }
}
