public function index(){
$barangs=\App\Models\Barang::latest()->get();
return view('barang.index',compact('barangs'));
}

public function store(Request $r){
$r->validate([
'kode_barang'=>'required|unique:barangs',
'nama_barang'=>'required'
]);

$data=$r->all();
$data['status']='tersedia';

\App\Models\Barang::create($data);
return back();
}

public function destroy($id){
\App\Models\Barang::destroy($id);
return back();
}