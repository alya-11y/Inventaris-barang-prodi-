<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PeminjamanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Peminjaman::with(['barang', 'user'])->latest()->get();
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Peminjam',
            'Nama Barang',
            'Kode Barang',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status',
        ];
    }

    public function map($peminjaman): array
    {
        $namaBarang = '-';
        $kodeBarang = '-';
        
        if ($peminjaman->barang) {
            $namaBarang = $peminjaman->barang->nama_barang;
            $kodeBarang = $peminjaman->barang->kode_barang;
        }

        return [
            $peminjaman->id,
            $peminjaman->user->name ?? 'User Dihapus',
            $namaBarang,
            $kodeBarang,
            $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('d-m-Y H:i') : '-',
            $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d-m-Y H:i') : '-',
            ucfirst($peminjaman->status),
        ];
    }
}
