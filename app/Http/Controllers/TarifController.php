<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\Tarif; 
use App\Models\LogAktivitas; 
use Illuminate\Support\Facades\Auth; 
 
class TarifController extends Controller 
{ 
    public function index() 
    { 
        $tarif = Tarif::all(); 
        return view('admin.tarif.index', compact('tarif')); 
    } 
 
    public function create() 
    { 
        return view('admin.tarif.create'); 
    } 
 
    public function store(Request $request) 
    { 
        $request->validate([ 
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya', 
            'tarif_per_jam' => 'required|numeric|min:0', 
        ]); 
 
        Tarif::create([ 
            'jenis_kendaraan' => $request->jenis_kendaraan, 
            'tarif_per_jam' => $request->tarif_per_jam, 
        ]); 
 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Menambah tarif: ' . $request->jenis_kendaraan, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil ditambahkan'); 
    } 
 
    public function edit($id) 
    { 
        $tarif = Tarif::findOrFail($id); 
        return view('admin.tarif.edit', compact('tarif')); 
    } 
 
    public function update(Request $request, $id) 
    { 
        $tarif = Tarif::findOrFail($id); 
         
        $request->validate([ 
            'tarif_per_jam' => 'required|numeric|min:0', 
        ]); 
 
        $tarif->update([ 
            'tarif_per_jam' => $request->tarif_per_jam, 
        ]); 
 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Mengupdate tarif id: ' . $id, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil diupdate');
         } 
 
    public function destroy($id) 
    { 
        $tarif = Tarif::findOrFail($id); 
        $tarif->delete(); 
         
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Menghapus tarif id: ' . $id, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('tarif.index')->with('success', 'Tarif dihapus'); 
    } 
} 