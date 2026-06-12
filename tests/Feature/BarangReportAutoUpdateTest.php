<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BarangReportAutoUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_updating_and_deleting_barang_refreshes_latest_report(): void
    {
        Storage::fake('public');
        Cache::flush();

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-report@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->post('/barang', [
            'kode_barang' => 'RPT-001',
            'nama_barang' => 'Barang Uji',
            'kategori' => 'Elektronik',
            'lokasi' => 'Lab',
            'kondisi' => 'baik',
        ]);

        $this->assertTrue(Cache::has('latest_barang_report'));
        $this->assertTrue(Storage::disk('public')->exists('reports/laporan-barang-terbaru.pdf'));

        $barang = Barang::first();

        $this->actingAs($admin)->put('/barang/' . $barang->id, [
            'kode_barang' => 'RPT-001',
            'nama_barang' => 'Barang Uji Diperbarui',
            'kategori' => 'Elektronik',
            'lokasi' => 'Lab',
            'kondisi' => 'baik',
        ]);

        $this->assertTrue(Cache::has('latest_barang_report'));
        $this->assertTrue(Storage::disk('public')->exists('reports/laporan-barang-terbaru.pdf'));

        $this->actingAs($admin)->delete('/barang/' . $barang->id);

        $this->assertTrue(Cache::has('latest_barang_report'));
        $this->assertTrue(Storage::disk('public')->exists('reports/laporan-barang-terbaru.pdf'));
    }

    public function test_latest_report_download_uses_no_cache_headers(): void
    {
        Storage::fake('public');
        Cache::flush();

        $admin = User::create([
            'name' => 'Admin Download Test',
            'email' => 'admin-download@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->post('/barang', [
            'kode_barang' => 'RPT-002',
            'nama_barang' => 'Barang Unduh',
            'kategori' => 'Elektronik',
            'lokasi' => 'Lab',
            'kondisi' => 'baik',
        ]);

        $response = $this->actingAs($admin)->get('/download-latest-report');

        $response->assertStatus(200);
        $cacheControl = $response->headers->get('Cache-Control');
        $this->assertNotNull($cacheControl);
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
        $this->assertStringContainsString('must-revalidate', $cacheControl);
        $this->assertStringContainsString('max-age=0', $cacheControl);
        $this->assertSame('no-cache', $response->headers->get('Pragma'));
        $this->assertSame('0', $response->headers->get('Expires'));
    }
}
