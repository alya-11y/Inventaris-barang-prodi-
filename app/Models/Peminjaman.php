<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'barang_id',
        'user_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'datetime',
        'tanggal_kembali' => 'datetime',
    ];

    // Relasi ke barang
    public function barang()
    {
        return $this->belongsTo(Barang::class)->withTrashed();
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}