<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanOverdueTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_overdue_stats_on_peminjaman_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $barang = Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Laptop Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'barang_id' => $barang->id,
            'user_id' => $admin->id,
            'tanggal_pinjam' => now()->subDays(10),
            'tanggal_kembali' => now()->subDay(),
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($admin)->get('/peminjaman');

        $response->assertOk();
        $response->assertViewHas('stats', function ($stats) {
            return isset($stats['terlambat']) && $stats['terlambat'] === 1;
        });
    }

    public function test_user_can_view_return_reminder_on_peminjaman_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $barang = Barang::create([
            'kode_barang' => 'BRG-002',
            'nama_barang' => 'Printer Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang Admin',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'barang_id' => $barang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subDays(4),
            'tanggal_kembali' => now()->addDays(1),
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($user)->get('/peminjaman');

        $response->assertOk();
        $response->assertViewHas('reminders', function ($reminders) {
            return $reminders->count() === 1;
        });
    }

    public function test_returning_barang_with_lost_condition_marks_it_as_lost(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $barang = Barang::create([
            'kode_barang' => 'BRG-003',
            'nama_barang' => 'Mouse Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang Admin',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        $peminjaman = Peminjaman::create([
            'barang_id' => $barang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subDays(2),
            'tanggal_kembali' => now()->addDay(),
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($user)->post('/kembali/' . $peminjaman->id, ['kondisi' => 'hilang']);

        $response->assertRedirect();
        $barang->refresh();
        $this->assertSame('hilang', $barang->status);
        $this->assertSame('hilang', $barang->kondisi);
    }
}
