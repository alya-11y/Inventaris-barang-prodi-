public function up()
{
    Schema::create('barangs', function (Blueprint $table) {
        $table->id();
        $table->string('kode_barang')->unique();
        $table->string('nama_barang');
        $table->string('kategori');
        $table->string('lokasi');
        $table->enum('kondisi',['baik','rusak']);
        $table->enum('status',['tersedia','dipinjam']);
        $table->string('foto')->nullable();
        $table->timestamps();
    });
}