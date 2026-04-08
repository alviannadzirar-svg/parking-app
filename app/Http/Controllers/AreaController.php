<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\AreaParkir; 
use App\Models\LogAktivitas; 
use Illuminate\Support\Facades\Auth; 
 
class AreaController extends Controller 
{ 
    public function index() 
    { 
        $area = AreaParkir::all(); 
        return view('admin.area.index', compact('area')); 
    } 
 
    public function create() 
    { 
        return view('admin.area.create'); 
    } 
 
    public function store(Request $request) 
    { 
        $request->validate([ 
            'nama_area' => 'required', 
            'kapasitas' => 'required|integer|min:1', 
        ]); 
 
        AreaParkir::create($request->all()); 
 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Menambah area: ' . $request->nama_area, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('area.index')->with('success', 'Area berhasil ditambahkan'); 
    } 
 
    public function edit($id) 
    { 
        // Cari data berdasarkan primary key custom (id_area) 
        $area = AreaParkir::findOrFail($id); 
        return view('admin.area.edit', compact('area')); 
    } 
 
    public function update(Request $request, $id) 
    { 
        $area = AreaParkir::findOrFail($id); 
 
        $request->validate([ 
            'nama_area' => 'required|string|max:50', 
            'kapasitas' => 'required|integer|min:1', 
        ]); 
 
        // Validasi Logika: Kapasitas baru tidak boleh lebih kecil dari jumlah mobil yang sedang parkir 
        if ($request->kapasitas < $area->terisi) { 
            return back()->withErrors(['kapasitas' => 'Gagal! Kapasitas tidak boleh lebih kecil dari jumlah kendaraan yang sedang terisi (' . $area->terisi . ').']); 
        } 
 
        $area->update([ 
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas, 
        ]); 
 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Update area parkir: ' . $area->nama_area, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('area.index')->with('success', 'Data area parkir berhasil diperbarui.'); 
    } 
 
    public function destroy($id) 
    { 
        $area = AreaParkir::findOrFail($id); 
 
        // Validasi: Jangan hapus jika masih ada kendaraan parkir (terisi > 0) 
        if ($area->terisi > 0) { 
            return back()->with('error', 'Area tidak bisa dihapus karena masih ada kendaraan parkir di dalamnya!'); 
        } 
 
        // Simpan nama untuk log sebelum dihapus 
        $namaArea = $area->nama_area; 
         
        try { 
            $area->delete(); 
             
            LogAktivitas::create([ 
                'id_user' => Auth::user()->id_user, 
                'aktivitas' => 'Menghapus area parkir: ' . $namaArea, 
                'waktu_aktivitas' => now() 
            ]); 
 
            return redirect()->route('area.index')->with('success', 'Area parkir berhasil dihapus.'); 
             
        } catch (\Exception $e) { 
            // Menangani error foreign key jika area pernah dipakai transaksi 
            return back()->with('error', 'Gagal menghapus area. Area ini mungkin sudah memiliki riwayat transaksi.'); 
        } 
    } 
}