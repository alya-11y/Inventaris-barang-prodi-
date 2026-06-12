<?php

namespace App\Console\Commands;

use App\Models\Peminjaman;
use App\Models\User;
use App\Notifications\DueDateReminder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

#[Signature('app:check-due-dates {--days=1 : Jumlah hari sebelum tenggat untuk mengirim notifikasi} {--test-email= : Alamat email untuk mengirim notifikasi tes}')]
#[Description('Memeriksa peminjaman yang mendekati tenggat dan mengirim notifikasi')]
class CheckDueDates extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) ($this->option('days') ?? config('notifications.due_days'));
        $testEmail = $this->option('test-email');

        if ($testEmail) {
            $user = User::updateOrCreate([
                'email' => $testEmail,
            ], [
                'name' => 'Pengguna Tes',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);

            $dummyPeminjaman = (object) [
                'barang' => (object) ['nama_barang' => 'Buku Tes Pengembalian'],
                'tanggal_pinjam' => now(),
                'tanggal_kembali' => now()->addDays($days),
            ];

            $user->notify(new DueDateReminder($dummyPeminjaman));
            $this->info("Notifikasi tes dikirim ke {$testEmail}.");
            return 0;
        }

        // Ambil peminjaman yang belum dikembalikan dan tenggat dalam X hari
        $duePeminjamans = Peminjaman::where('status', '!=', 'kembali')
            ->whereNotNull('tanggal_kembali')
            ->where('tanggal_kembali', '<=', now()->addDays($days))
            ->where('tanggal_kembali', '>=', now())
            ->get();

        foreach ($duePeminjamans as $peminjaman) {
            // Kirim notifikasi ke user
            $peminjaman->user->notify(new DueDateReminder($peminjaman));
            $this->info("Notifikasi dikirim ke {$peminjaman->user->email} untuk barang {$peminjaman->barang->nama_barang}");
        }

        $this->info("Pemeriksaan tenggat selesai. {$duePeminjamans->count()} notifikasi dikirim untuk tenggat dalam {$days} hari.");
    }
}
