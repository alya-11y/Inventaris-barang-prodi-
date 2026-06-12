<!DOCTYPE html>
<html>
<head>
    <title>Laporan Inventaris Barang</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 5px; }
        .subtitle { font-size: 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-transform: uppercase; font-size: 11px; }
        tr:nth-child(even) { background-color: #fafafa; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; color: #777; border-top: 1px solid #ddd; padding-top: 5px; }
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 10px; }
        .status-tersedia { color: #28a745; }
        .status-dipinjam { color: #fd7e14; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LAPORAN INVENTARIS BARANG</div>
        <div class="subtitle">Sistem Pengelolaan Barang - Inventaris Pro</div>
        <p>Tanggal Generate: {{ $generated_at ?? date('d F Y, H:i') }}</p>
        <p style="font-size: 11px; color: #666;">Laporan ini diupdate otomatis setiap ada perubahan data barang</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">ID</th>
                <th width="18%">Kode Barang</th>
                <th width="18%">Nama Barang</th>
                <th width="14%">Kategori</th>
                <th width="14%">Lokasi</th>
                <th width="10%">Kondisi</th>
                <th width="10%">Status</th>
                <th width="8%">Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $b)
                <tr>
                    <td style="text-align: center;">{{ $b->id }}</td>
                    <td style="font-family: monospace;">{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori }}</td>
                    <td>{{ $b->lokasi }}</td>
                    <td>{{ ucfirst($b->kondisi) }}</td>
                    <td class="status-{{ $b->status }}">
                        {{ ucfirst($b->status) }}
                    </td>
                    <td>{{ $b->created_at ? $b->created_at->format('d-m-Y H:i') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis oleh Sistem Inventaris Pro - {{ date('Y') }}
    </div>
</body>
</html>
