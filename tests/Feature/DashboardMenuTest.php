<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_quick_access_menu(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test-user@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Menu Cepat');
        $response->assertSee('Riwayat Peminjaman');
        $response->assertSee('Pengembalian');
    }
}
