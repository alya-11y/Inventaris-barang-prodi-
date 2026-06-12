<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOverdueUserNoticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_overdue_user_names_in_sidebar(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-overdue@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $barang = Barang::create([
            'kode_barang' => 'OVD-001',
            'nama_barang' => 'Laptop Uji',
            'kategori' => 'Elektronik',
            'lokasi' => 'Lab',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'barang_id' => $barang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subDays(10),
            'tanggal_kembali' => now()->subDay(),
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Lewat Tenggat');
        $response->assertSee('Budi Santoso');
    }
}
