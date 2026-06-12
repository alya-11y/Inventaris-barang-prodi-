<?php

namespace App\Observers;

use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BarangObserver
{
    /**
     * Handle the Barang "created" event.
     */
    public function created(Barang $barang): void
    {
        $this->regenerateLatestReport();
    }

    /**
     * Handle the Barang "updated" event.
     */
    public function updated(Barang $barang): void
    {
        $this->regenerateLatestReport();
    }

    /**
     * Handle the Barang "deleted" event.
     */
    public function deleted(Barang $barang): void
    {
        $this->regenerateLatestReport();
    }

    /**
     * Handle the Barang "restored" event.
     */
    public function restored(Barang $barang): void
    {
        $this->regenerateLatestReport();
    }

    /**
     * Handle the Barang "force deleted" event.
     */
    public function forceDeleted(Barang $barang): void
    {
        $this->regenerateLatestReport();
    }

    /**
     * Regenerate the latest barang report PDF and cache it
     */
    private function regenerateLatestReport()
    {
        try {
            // Ambil data barang yang belum dihapus
            $data = Barang::orderBy('nama_barang', 'asc')->get();

            if ($data->isNotEmpty()) {
                // Generate PDF
                $pdf = Pdf::loadView('pdf.barang', [
                    'data' => $data,
                    'generated_at' => Carbon::now()->format('d/m/Y H:i:s')
                ]);

                // Simpan PDF ke storage public
                $filename = 'laporan-barang-terbaru.pdf';
                $path = 'reports/' . $filename;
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

                // Log aktivitas
                \Log::info('Laporan barang terbaru berhasil di-regenerate', [
                    'total_barang' => $data->count(),
                    'generated_at' => Carbon::now()
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Gagal regenerate laporan barang: ' . $e->getMessage());
        }
    }
}
