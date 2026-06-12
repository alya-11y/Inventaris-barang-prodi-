public function index(){
$data=\App\Models\Peminjaman::with('barang')->get();
return view('peminjaman.index',compact('data'));
}

public function store(Request $r){
\App\Models\Peminjaman::create([
'barang_id'=>$r->barang_id,
'user_id'=>auth()->id(),
'tanggal_pinjam'=>now(),
'status'=>'dipinjam'
]);

\App\Models\Barang::where('id',$r->barang_id)
->update(['status'=>'dipinjam']);

return back();
}

public function kembali($id){
$p=\App\Models\Peminjaman::findOrFail($id);

$p->update([
'status'=>'kembali',
'tanggal_kembali'=>now()
]);

$p->barang->update(['status'=>'tersedia']);

return back();
}