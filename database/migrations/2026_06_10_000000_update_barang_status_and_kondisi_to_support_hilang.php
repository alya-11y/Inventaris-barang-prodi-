<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            Schema::create('barangs_new', function (Blueprint $table) {
                $table->id();
                $table->string('kode_barang')->unique();
                $table->string('nama_barang');
                $table->string('kategori');
                $table->string('lokasi');
                $table->enum('kondisi', ['baik', 'rusak', 'hilang']);
                $table->enum('status', ['tersedia', 'dipinjam', 'hilang']);
                $table->string('foto')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });

            DB::statement('INSERT INTO barangs_new (id, kode_barang, nama_barang, kategori, lokasi, kondisi, status, foto, created_at, updated_at, deleted_at) SELECT id, kode_barang, nama_barang, kategori, lokasi, kondisi, status, foto, created_at, updated_at, deleted_at FROM barangs');

            Schema::drop('barangs');
            Schema::rename('barangs_new', 'barangs');

            return;
        }

        DB::statement("ALTER TABLE barangs MODIFY COLUMN kondisi ENUM('baik', 'rusak', 'hilang') NOT NULL");
        DB::statement("ALTER TABLE barangs MODIFY COLUMN status ENUM('tersedia', 'dipinjam', 'hilang') NOT NULL");
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            Schema::create('barangs_old', function (Blueprint $table) {
                $table->id();
                $table->string('kode_barang')->unique();
                $table->string('nama_barang');
                $table->string('kategori');
                $table->string('lokasi');
                $table->enum('kondisi', ['baik', 'rusak']);
                $table->enum('status', ['tersedia', 'dipinjam']);
                $table->string('foto')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });

            DB::statement('INSERT INTO barangs_old (id, kode_barang, nama_barang, kategori, lokasi, kondisi, status, foto, created_at, updated_at, deleted_at) SELECT id, kode_barang, nama_barang, kategori, lokasi, kondisi, status, foto, created_at, updated_at, deleted_at FROM barangs');

            Schema::drop('barangs');
            Schema::rename('barangs_old', 'barangs');

            return;
        }

        DB::statement("ALTER TABLE barangs MODIFY COLUMN kondisi ENUM('baik', 'rusak') NOT NULL");
        DB::statement("ALTER TABLE barangs MODIFY COLUMN status ENUM('tersedia', 'dipinjam') NOT NULL");
    }
};
