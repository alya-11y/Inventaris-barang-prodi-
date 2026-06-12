<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Notifikasi Tenggat
    |--------------------------------------------------------------------------
    |
    | Pengaturan untuk notifikasi tenggat pengembalian barang.
    |
    */

    'due_days' => env('NOTIFICATION_DUE_DAYS', 1), // Jumlah hari sebelum tenggat untuk mengirim notifikasi

    'email_subject' => 'Peringatan Tenggat Pengembalian Barang',

    'email_greeting' => 'Halo :name,',

    'email_lines' => [
        'Barang yang Anda pinjam akan segera jatuh tempo.',
        'Detail Peminjaman:',
        'Barang: :barang',
        'Tanggal Pinjam: :pinjam',
        'Tanggal Kembali: :kembali',
        'Harap kembalikan barang tepat waktu untuk menghindari denda.',
    ],

    'email_action' => 'Lihat Peminjaman',
    'email_action_url' => '/peminjaman',
];