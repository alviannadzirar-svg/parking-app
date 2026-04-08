<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\Kendaraan; 
use App\Models\LogAktivitas; 
use Illuminate\Support\Facades\Auth; 
 
class KendaraanController extends Controller 
{ 
    public function index() 
    { 
        $kendaraan = Kendaraan::paginate(10); // Pakai pagination biar rapi 
        return view('admin.kendaraan.index', compact('kendaraan')); 
    } 
 
    public function create() 
    { 
        return view('admin.kendaraan.create'); 
    } 
 
    public function store(Request $request) 
    { 
        $request->validate([ 
            'plat_nomor' => 'required|unique:tb_kendaraan,plat_nomor', 
            'jenis_kendaraan' => 'required', 
            'warna' => 'nullable', 
            'pemilik' => 'nullable', 
        ]); 
 
        Kendaraan::create($request->all()); 
 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Menambah kendaraan: ' . $request->plat_nomor, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan'); 
    } 
     
    public function edit($id) 
    { 
        $kendaraan = Kendaraan::findOrFail($id); 
        return view('admin.kendaraan.edit', compact('kendaraan')); 
    }
     public function update(Request $request, $id) 
    { 
        $kendaraan = Kendaraan::findOrFail($id); 
 
        $request->validate([ 
            // Validasi Unique mengabaikan ID saat ini agar tidak error jika plat nomor tidak diganti 
            'plat_nomor' => 'required|max:15|unique:tb_kendaraan,plat_nomor,'.$id.',id_kendaraan', 
            'jenis_kendaraan' => 'required', 
            'warna' => 'nullable|max:20', 
            'pemilik' => 'nullable|max:100', 
        ]); 
 
        $oldPlat = $kendaraan->plat_nomor; 
 
        $kendaraan->update([ 
            'plat_nomor' => strtoupper($request->plat_nomor), 
            'jenis_kendaraan' => $request->jenis_kendaraan, 
            'warna' => $request->warna, 
            'pemilik' => $request->pemilik, 
        ]); 
 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => "Update kendaraan $oldPlat menjadi " . strtoupper($request->plat_nomor), 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui'); 
    } 
 
    public function destroy($id) 
    { 
        $kendaraan = Kendaraan::findOrFail($id); 
        $plat = $kendaraan->plat_nomor; 
 
        try { 
            $kendaraan->delete(); 
 
            LogAktivitas::create([ 
                'id_user' => Auth::user()->id_user, 
                'aktivitas' => "Menghapus kendaraan: $plat", 
                'waktu_aktivitas' => now() 
            ]); 
 
            return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil dihapus'); 
 
        } catch (\Illuminate\Database\QueryException $e) { 
            // Error handling jika kendaraan sudah pernah transaksi (Foreign Key Constraint) 
            return back()->with('error', 'Gagal menghapus! Kendaraan ini memiliki riwayat transaksi parkir.'); 
        } 
    } 
}