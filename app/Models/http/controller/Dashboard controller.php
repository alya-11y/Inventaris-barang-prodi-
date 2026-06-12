public function index(){
return view('dashboard',[
'total'=>\App\Models\Barang::count(),
'dipinjam'=>\App\Models\Barang::where('status','dipinjam')->count(),
'tersedia'=>\App\Models\Barang::where('status','tersedia')->count()
]);
}