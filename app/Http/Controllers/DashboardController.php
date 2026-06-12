<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Kondisi
        $kondisi = [
            'baik' => Barang::where('kondisi', 'baik')->count(),
            'rusak' => Barang::where('kondisi', 'rusak')->count(),
        ];

        // Tren Peminjaman 7 Hari Terakhir
        $labels = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->translatedFormat('d M');
            $data[] = Peminjaman::whereDate('tanggal_pinjam', $date->toDateString())->count();
        }

        return view('dashboard', [
            'total' => Barang::count(),
            'dipinjam' => Barang::where('status', 'dipinjam')->count(),
            'tersedia' => Barang::where('status', 'tersedia')->count(),
            'kondisi' => $kondisi,
            'tren_peminjaman' => [
                'labels' => $labels,
                'data' => $data
            ]
        ]);
    }
}
