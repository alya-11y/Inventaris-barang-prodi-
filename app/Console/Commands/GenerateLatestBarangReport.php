<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

#[Signature('app:generate-latest-barang-report')]
#[Description('Generate the latest barang report PDF and cache it')]
class GenerateLatestBarangReport extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai generate laporan barang terbaru...');

        try {
            // Ambil data barang yang belum dihapus
            $data = Barang::orderBy('nama_barang', 'asc')->get();

            if ($data->isEmpty()) {
                $this->warn('Tidak ada data barang untuk di-generate laporan.');
                return Command::FAILURE;
            }

            $this->info("Menemukan {$data->count()} barang aktif.");

            // Generate PDF
            $pdf = Pdf::loadView('pdf.barang', [
                'data' => $data,
                'generated_at' => Carbon::now()->format('d/m/Y H:i:s')
            ]);

            // Simpan PDF ke storage public
            $filename = 'laporan-barang-terbaru.pdf';
            $path = 'reports/' . $filename;

            // Buat direktori jika belum ada
            Storage::disk('public')->makeDirectory('reports');

            Storage::disk('public')->put($path, $pdf->output());

            // Cache informasi laporan
            Cache::put('latest_barang_report', [
                'filename' => $filename,
                'path' => $path,
                'url' => Storage::disk('public')->url($path),
                'generated_at' => Carbon::now()->format('d/m/Y H:i:s'),
                'total_items' => $data->count()
            ], now()->addDays(30)); // Cache selama 30 hari

            $this->info('✅ Laporan barang terbaru berhasil di-generate!');
            $this->info("📄 File tersimpan di: storage/app/{$path}");
            $this->info("🔗 URL akses: " . Storage::url($path));
            $this->info("📊 Total barang: {$data->count()}");
            $this->info("🕒 Generated at: " . Carbon::now()->format('d/m/Y H:i:s'));

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Gagal generate laporan barang: ' . $e->getMessage());
            \Log::error('GenerateLatestBarangReport command failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
