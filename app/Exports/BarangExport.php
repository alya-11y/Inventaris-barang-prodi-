<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BarangExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        // Hanya ambil barang yang belum dihapus (soft delete)
        return Barang::orderBy('nama_barang', 'asc')->get();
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
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Lokasi',
            'Kondisi',
            'Status',
            'Tanggal Dibuat',
        ];
    }

    public function map($barang): array
    {
        return [
            $barang->id,
            $barang->kode_barang,
            $barang->nama_barang,
            $barang->kategori,
            $barang->lokasi,
            ucfirst($barang->kondisi),
            ucfirst($barang->status),
            $barang->created_at ? $barang->created_at->format('d-m-Y H:i') : '-',
        ];
    }
}
