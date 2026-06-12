<?php
require __DIR__ . '/vendor/autoload.php';
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

try {
    $peminjamans = Peminjaman::where('status', 'dipinjam')
        ->whereNotNull('tanggal_kembali')
        ->where('tanggal_kembali', '<=', now()->addDays(3))
        ->where('tanggal_kembali', '>=', now())
        ->get();

    echo "Jumlah peminjaman mendekati tenggat: " . $peminjamans->count() . "\n";

    foreach ($peminjamans as $p) {
        echo "- Barang: " . $p->barang->nama_barang . ", Tenggat: " . $p->tanggal_kembali->format('d M Y') . ", User ID: " . $p->user_id . "\n";
    }

    if ($peminjamans->isEmpty()) {
        echo "Tidak ada peminjaman yang mendekati tenggat.\n";
        echo "Cek peminjaman aktif:\n";
        $active = Peminjaman::where('status', 'dipinjam')->get();
        foreach ($active as $a) {
            echo "- ID: " . $a->id . ", Barang: " . $a->barang->nama_barang . ", Tenggat: " . ($a->tanggal_kembali ? $a->tanggal_kembali->format('d M Y') : 'NULL') . "\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
