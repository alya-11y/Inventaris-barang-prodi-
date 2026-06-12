<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_peminjaman_by_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $overdueBarang = Barang::create([
            'kode_barang' => 'BRG-101',
            'nama_barang' => 'Laptop Lewat Tenggat',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        $upcomingBarang = Barang::create([
            'kode_barang' => 'BRG-102',
            'nama_barang' => 'Proyektor Akan Jatuh Tempo',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang Meeting',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'barang_id' => $overdueBarang->id,
            'user_id' => $admin->id,
            'tanggal_pinjam' => now()->subDays(10),
            'tanggal_kembali' => now()->subDay(),
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'barang_id' => $upcomingBarang->id,
            'user_id' => $admin->id,
            'tanggal_pinjam' => now()->subDays(2),
            'tanggal_kembali' => now()->addDays(2),
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($admin)->get('/peminjaman?status_filter=terlambat');

        $response->assertOk();
        $response->assertSee('Laptop Lewat Tenggat');
        $response->assertDontSee('Proyektor Akan Jatuh Tempo');
        $response->assertSee('Filter Status');
    }
}
