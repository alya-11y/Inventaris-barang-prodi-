<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserPeminjamanViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_peminjaman_page_shows_only_deadline_reminder_and_history(): void
    {
        $user = User::create([
            'name' => 'User Test',
            'email' => 'user-peminjaman@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $barang = Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Laptop Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        Peminjaman::create([
            'barang_id' => $barang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDay(),
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($user)->get('/peminjaman');

        $response->assertStatus(200);
        $response->assertDontSee('Ajukan Peminjaman Baru');
        $response->assertSee('Ringkasan Peminjaman Saya');
        $response->assertSee('Peringatan Tenggat');
        $response->assertDontSee('Riwayat Peminjaman');
    }

    public function test_user_history_page_excludes_active_borrowings(): void
    {
        $user = User::create([
            'name' => 'User History',
            'email' => 'user-history@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $activeBarang = Barang::create([
            'kode_barang' => 'BRG-002',
            'nama_barang' => 'Monitor Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $returnedBarang = Barang::create([
            'kode_barang' => 'BRG-003',
            'nama_barang' => 'Keyboard Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        Peminjaman::create([
            'barang_id' => $activeBarang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subDays(2),
            'tanggal_kembali' => now()->addDay(),
            'status' => 'dipinjam',
        ]);

        $returnedBorrowing = Peminjaman::create([
            'barang_id' => $returnedBarang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subDays(5),
            'tanggal_kembali' => now()->subDay(),
            'status' => 'kembali',
        ]);

        $response = $this->actingAs($user)->get('/riwayat');

        $response->assertStatus(200);
        $response->assertDontSee('Monitor Test');
        $response->assertSee('Keyboard Test');
    }

    public function test_user_can_cancel_a_pending_borrowing_request(): void
    {
        $user = User::create([
            'name' => 'User Cancel',
            'email' => 'user-cancel@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $barang = Barang::create([
            'kode_barang' => 'BRG-006',
            'nama_barang' => 'Printer Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        $peminjaman = Peminjaman::create([
            'barang_id' => $barang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now(),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->post(route('peminjaman.batal', $peminjaman));

        $response->assertRedirect();
        $this->assertDatabaseHas('peminjamans', ['id' => $peminjaman->id, 'status' => 'ditolak']);
        $this->assertDatabaseHas('barangs', ['id' => $barang->id, 'status' => 'tersedia']);
    }

    public function test_user_sees_detailed_pending_and_active_sections(): void
    {
        $user = User::create([
            'name' => 'User Detailed Sections',
            'email' => 'user-detailed-sections@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $pendingBarang = Barang::create([
            'kode_barang' => 'BRG-007',
            'nama_barang' => 'Camera Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        $activeBarang = Barang::create([
            'kode_barang' => 'BRG-008',
            'nama_barang' => 'Proyektor Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'barang_id' => $pendingBarang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subHours(2),
            'status' => 'pending',
        ]);

        Peminjaman::create([
            'barang_id' => $activeBarang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subDays(1),
            'tanggal_kembali' => now()->addDays(2),
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($user)->get('/peminjaman');

        $response->assertStatus(200);
        $response->assertSee('Pengajuan Menunggu Persetujuan');
        $response->assertSee('Batalkan');
        $response->assertSee('Barang Sedang Dipinjam');
    }

    public function test_user_page_separates_active_borrowings_from_history(): void
    {
        $user = User::create([
            'name' => 'User Separate Sections',
            'email' => 'user-separate-sections@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $activeBarang = Barang::create([
            'kode_barang' => 'BRG-004',
            'nama_barang' => 'Tablet Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $historyBarang = Barang::create([
            'kode_barang' => 'BRG-005',
            'nama_barang' => 'Mouse Test',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang IT',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        Peminjaman::create([
            'barang_id' => $activeBarang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subDays(1),
            'tanggal_kembali' => now()->addDays(2),
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'barang_id' => $historyBarang->id,
            'user_id' => $user->id,
            'tanggal_pinjam' => now()->subDays(6),
            'tanggal_kembali' => now()->subDays(1),
            'status' => 'kembali',
        ]);

        $response = $this->actingAs($user)->get('/peminjaman');

        $response->assertStatus(200);
        $response->assertSee('Barang Sedang Dipinjam');
        $response->assertSee('Tablet Test');
        $response->assertDontSee('Lihat Riwayat Peminjaman');
        $response->assertDontSee('Riwayat Peminjaman Selesai');
    }

    public function test_history_page_does_not_overlay_sidebar_menu(): void
    {
        $user = User::create([
            'name' => 'User History Sidebar',
            'email' => 'user-history-sidebar@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/riwayat');

        $response->assertStatus(200);
        $response->assertSee('Riwayat Seluruh Peminjaman');
        $response->assertDontSee('position-absolute bottom-0 w-100 p-4');
    }
}
