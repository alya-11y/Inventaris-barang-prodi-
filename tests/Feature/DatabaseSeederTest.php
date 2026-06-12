<?php

namespace Tests\Feature;

use App\Models\Barang;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_keeps_existing_barang_data_without_inserting_example_items(): void
    {
        Barang::create([
            'kode_barang' => 'EXIST-001',
            'nama_barang' => 'Barang Lama',
            'kategori' => 'Elektronik',
            'lokasi' => 'Ruang Laboratorium',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('barangs', ['kode_barang' => 'EXIST-001']);
        $this->assertDatabaseMissing('barangs', ['kode_barang' => 'PRO-001']);
        $this->assertDatabaseMissing('barangs', ['kode_barang' => 'PRN-001']);
        $this->assertSame(1, Barang::count());
    }
}
