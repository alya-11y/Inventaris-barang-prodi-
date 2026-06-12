<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanExport;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Peminjaman::with(['barang', 'user']);

        if ($user->role != 'admin') {
            $query->where('user_id', $user->id);
        }

        $search = $request->query('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('barang', function ($bq) use ($search) {
                    $bq->where('nama_barang', 'like', "%{$search}%");
                })->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                });
            });
        }

        $selectedFilter = $request->query('status_filter', 'all');

        // Kategori Data
        $pendingBorrowings = (clone $query)->where('status', 'pending')->latest()->get();
        $activeBorrowings = (clone $query)->where('status', 'dipinjam')->latest()->get();
        $overdueBorrowings = (clone $query)
            ->where('status', 'dipinjam')
            ->whereNotNull('tanggal_kembali')
            ->where('tanggal_kembali', '<', now())
            ->latest()
            ->get();

        $historyStatuses = ['kembali', 'ditolak'];
        $historyBorrowingsQuery = (clone $query)->whereIn('status', $historyStatuses);

        if ($selectedFilter === 'pending') {
            $activeBorrowings = collect([]);
        } elseif ($selectedFilter === 'terlambat') {
            $pendingBorrowings = collect([]);
            $activeBorrowings = $overdueBorrowings;
        } elseif ($selectedFilter === 'selesai') {
            $pendingBorrowings = collect([]);
            $activeBorrowings = $historyBorrowingsQuery->latest()->get();
        }
        $reminders = (clone $query)
            ->where('status', 'dipinjam')
            ->whereNotNull('tanggal_kembali')
            ->whereBetween('tanggal_kembali', [now()->startOfDay(), now()->addDays(3)->endOfDay()])
            ->latest()
            ->get();

        $historyBorrowings = $historyBorrowingsQuery->latest()->paginate(10);

        $available = Barang::where('status', 'tersedia')->where('kondisi', 'baik')->get();

        $stats = [
            'pending' => $pendingBorrowings->count(),
            'dipinjam' => $activeBorrowings->count(),
            'terlambat' => $overdueBorrowings->count(),
            'selesai' => $historyBorrowings->total(),
            'tersedia' => $available->count(),
        ];

        return view('peminjaman.index', compact('pendingBorrowings', 'activeBorrowings', 'historyBorrowings', 'available', 'stats', 'reminders', 'selectedFilter'));
    }

    public function pengembalian(Request $request)
    {
        $user = auth()->user();
        $query = Peminjaman::with(['barang', 'user'])->where('status', 'dipinjam');

        if ($user->role != 'admin') {
            $query->where('user_id', $user->id);
        }

        $search = $request->query('search');
        if ($search) {
            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%");
            })->orWhereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $activeBorrowings = $query->latest()->get();

        return view('peminjaman.pengembalian', compact('activeBorrowings'));
    }

    public function store(Request $request)
    {
        $request->validate(['barang_id' => 'required|exists:barangs,id']);
        $barang = Barang::findOrFail($request->barang_id);
        
        if ($barang->status !== 'tersedia' || $barang->kondisi !== 'baik') {
            return back()->with('error', 'Barang tidak tersedia atau tidak dalam kondisi baik.');
        }

        Peminjaman::create([
            'barang_id' => $barang->id,
            'user_id' => auth()->id(),
            'tanggal_pinjam' => now(),
            'status' => 'pending', // Awalnya pending
        ]);

        // Status barang jadi 'dipesan' atau tetap 'tersedia' tapi dikunci
        $barang->update(['status' => 'dipinjam']); 

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan admin.');
    }

    public function setujui(Peminjaman $peminjaman)
    {
        $peminjaman->update([
            'status' => 'dipinjam',
            'tanggal_kembali' => now()->addDays(7), // Default 7 hari
        ]);
        return back()->with('success', 'Peminjaman disetujui dengan tenggat 7 hari.');
    }

    public function tolak(Peminjaman $peminjaman)
    {
        $peminjaman->update(['status' => 'ditolak']);
        $peminjaman->barang->update(['status' => 'tersedia']);
        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function batal(Peminjaman $peminjaman)
    {
        if (auth()->user()->role !== 'admin' && $peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'pending') {
            return back()->with('info', 'Pengajuan ini tidak bisa dibatalkan.');
        }

        $peminjaman->update(['status' => 'ditolak']);
        $peminjaman->barang->update(['status' => 'tersedia']);

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    public function kembali(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'kembali') {
            return back()->with('info', 'Barang sudah dikembalikan.');
        }

        $request->validate([
            'kondisi' => 'required|in:baik,rusak,hilang',
        ]);

        $peminjaman->update([
            'status' => 'kembali',
            'tanggal_kembali' => now(),
        ]);

        // Update status barang jadi tersedia, atau hilang bila kondisi dinyatakan hilang
        $updateData = ['status' => 'tersedia'];
        if ($request->has('kondisi')) {
            $updateData['kondisi'] = $request->kondisi;
            $updateData['status'] = $request->kondisi === 'hilang' ? 'hilang' : 'tersedia';
        }
        
        $peminjaman->barang->update($updateData);

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }

    public function editTanggalKembali(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date|after_or_equal:today',
        ]);

        $peminjaman->update([
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);

        return back()->with('success', 'Tanggal tenggat pengembalian berhasil diubah.');
    }

    public function exportPdf()
    {
        $data = Peminjaman::with(['barang', 'user'])->latest()->get();

        if($data->isEmpty()) {
            return back()->with('error', 'Tidak ada data peminjaman untuk diekspor.');
        }

        $pdf = Pdf::loadView('pdf.peminjaman', ['data' => $data]);
        return $pdf->download('laporan-peminjaman.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new PeminjamanExport, 'laporan-peminjaman.xlsx');
    }

    public function history()
    {
        $query = Peminjaman::with(['barang', 'user']);
        
        if (auth()->user()->role != 'admin') {
            $query->where('user_id', auth()->id());
        }

        $history = $query->whereIn('status', ['kembali', 'ditolak'])
            ->latest()
            ->paginate(20);

        return view('peminjaman.history', compact('history'));
    }
}
