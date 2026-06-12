<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BarangExport;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategori = $request->query('kategori');
        $status = $request->query('status');
        $kondisi = $request->query('kondisi');

        $barangs = Barang::query()
            ->with(['peminjamans' => function($q) {
                $q->latest();
            }])
            ->when($search, function ($query, $search) {
                return $query->where('nama_barang', 'like', "%{$search}%")
                             ->orWhere('kode_barang', 'like', "%{$search}%");
            })
            ->when($kategori, function ($query, $kategori) {
                return $query->where('kategori', $kategori);
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($kondisi, function ($query, $kondisi) {
                return $query->where('kondisi', $kondisi);
            })
            ->latest()
            ->paginate(10);

        // Statistik untuk widget - hanya hitung barang yang belum dihapus
        $stats = [
            'total' => Barang::count(),
            'baik' => Barang::where('kondisi', 'baik')->count(),
            'rusak' => Barang::where('kondisi', 'rusak')->count(),
            'dipinjam' => Barang::where('status', 'dipinjam')->count(),
        ];

        $categories = Barang::distinct()->orderBy('kategori')->pluck('kategori');
        $latestReportInfo = Cache::get('latest_barang_report');

        return view('barang.index', compact('barangs', 'stats', 'categories', 'latestReportInfo'));
    }

    public function store(Request $request)
    {
        Log::info('Barang store called', $request->all());

        $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required|in:baik,rusak,hilang',
            'foto' => 'nullable|image|max:2048',
        ]);

        Log::info('Validation passed');

        $data = $request->only(['kode_barang', 'nama_barang', 'kategori', 'lokasi', 'kondisi']);
        $data['status'] = $request->kondisi === 'hilang' ? 'hilang' : 'tersedia';

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['foto'] = 'uploads/' . $filename;
        }

        Barang::create($data);
        $this->regenerateLatestReport();

        Log::info('Barang created', $data);

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $history = Peminjaman::with('user')
            ->where('barang_id', $barang->id)
            ->latest()
            ->get();

        return view('barang.show', compact('barang', 'history'));
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required',
            'kategori' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required|in:baik,rusak,hilang',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['kode_barang', 'nama_barang', 'kategori', 'lokasi', 'kondisi']);
        $data['status'] = $request->kondisi === 'hilang'
            ? 'hilang'
            : ($barang->status === 'hilang' ? 'tersedia' : $barang->status);

        if ($request->hasFile('foto')) {
            if ($barang->foto && file_exists(public_path($barang->foto))) {
                unlink(public_path($barang->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['foto'] = 'uploads/' . $filename;
        }

        $barang->update($data);
        $this->regenerateLatestReport();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto && file_exists(public_path($barang->foto))) {
            unlink(public_path($barang->foto));
        }

        $barang->delete();
        $this->regenerateLatestReport();

        return redirect()->back()->with('success', 'Barang berhasil dihapus.');
    }

    public function exportPdf()
    {
        // Hanya ambil barang yang belum dihapus (soft delete)
        $data = Barang::orderBy('nama_barang', 'asc')->get();

        if($data->isEmpty()) {
            return back()->with('error', 'Tidak ada data barang untuk diekspor.');
        }

        $pdf = Pdf::loadView('pdf.barang', ['data' => $data]);
        $downloadName = 'laporan-barang-' . now()->timestamp . '.pdf';
        $response = $pdf->download($downloadName);
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $downloadName . '"');

        return $response;
    }

    public function exportExcel()
    {
        return Excel::download(new BarangExport, 'laporan-barang.xlsx');
    }

    public function downloadLatestReport()
    {
        // Pastikan laporan terbaru selalu di-generate ulang sebelum diunduh
        $this->regenerateLatestReport();

        $reportInfo = Cache::get('latest_barang_report');

        if ($reportInfo && Storage::disk('public')->exists($reportInfo['path'])) {
            $downloadName = 'laporan-barang-terbaru-' . now()->timestamp . '.pdf';
            $response = Storage::disk('public')->download($reportInfo['path'], $downloadName);
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            $response->headers->set('Content-Disposition', 'attachment; filename="' . $downloadName . '"');

            return $response;
        }

        // Fallback ke export biasa jika gagal
        return $this->exportPdf();
    }

    private function regenerateLatestReport()
    {
        try {
            $data = Barang::orderBy('nama_barang', 'asc')->get();

            $pdf = Pdf::loadView('pdf.barang', [
                'data' => $data,
                'generated_at' => \Carbon\Carbon::now()->format('d/m/Y H:i:s')
            ]);

            $filename = 'laporan-barang-terbaru.pdf';
            $path = 'reports/' . $filename;
            Storage::disk('public')->makeDirectory('reports');
            Storage::disk('public')->put($path, $pdf->output());

            Cache::put('latest_barang_report', [
                'filename' => $filename,
                'path' => $path,
                'url' => Storage::disk('public')->url($path),
                'generated_at' => \Carbon\Carbon::now()->format('d/m/Y H:i:s'),
                'total_items' => $data->count()
            ], now()->addDays(30));
        } catch (\Exception $e) {
            \Log::error('Manual regenerate laporan barang failed: ' . $e->getMessage());
        }
    }
}
