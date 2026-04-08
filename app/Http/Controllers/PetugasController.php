<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\Transaksi; 
use App\Models\Kendaraan; 
use App\Models\Tarif; 
use App\Models\AreaParkir; 
use Illuminate\Support\Facades\Auth; 
use Carbon\Carbon; 
 
class PetugasController extends Controller 
{ 
    // 1. Dashboard: Menampilkan kendaraan yang SEDANG PARKIR (status 'masuk') 
    public function index() 
    { 
        $transaksi = Transaksi::where('status', 'masuk') 
                    ->with(['kendaraan', 'area']) 
                    ->orderBy('waktu_masuk', 'desc') 
                    ->get(); 
         
        return view('petugas.index', compact('transaksi')); 
    } 
 
    // 2. Form Kendaraan Masuk
    public function createEntry()
    { 
        $tarif = Tarif::all(); 
        $area = AreaParkir::all(); 
        return view('petugas.create_entry', compact('tarif', 'area')); 
    }
     // 3. Proses Simpan Masuk (Parkir dimulai) 
    public function storeEntry(Request $request) 
    { 
        $request->validate([ 
            'plat_nomor' => 'required', 
            'id_tarif' => 'required', // Ini menentukan jenis kendaraan 
            'id_area' => 'required', 
        ]); 
 
        // A. Cek atau Buat Data Kendaraan 
        // Kita cari tarif dulu untuk tahu jenis kendaraannya (motor/mobil) 
        $tarif = Tarif::findOrFail($request->id_tarif); 
         
        // Cek apakah plat nomor sudah ada di database, kalau belum buat baru 
        $kendaraan = Kendaraan::firstOrCreate( 
            ['plat_nomor' => strtoupper($request->plat_nomor)], 
            ['jenis_kendaraan' => $tarif->jenis_kendaraan] 
        ); 
 
        // B. Cek apakah kendaraan ini statusnya masih parkir (double entry prevention) 
        $isParked = Transaksi::where('id_kendaraan', $kendaraan->id_kendaraan) 
                    ->where('status', 'masuk')->exists(); 
 
        if($isParked) { 
            return back()->with('error', 'Kendaraan dengan plat ini masih tercatat parkir!'); 
        } 
 
        // C. Simpan Transaksi 
        $transaksi = Transaksi::create([ 
            'id_kendaraan' => $kendaraan->id_kendaraan, 
            'id_tarif' => $tarif->id_tarif, 
            'id_area' => $request->id_area, 
            'id_user' => Auth::user()->id_user, // Petugas yang input 
            'waktu_masuk' => now(), 
            'status' => 'masuk', 
            'biaya_total' => 0 
        ]); 
 
        // D. Update Kapasitas Area 
        AreaParkir::where('id_area', $request->id_area)->increment('terisi'); 
 
        // Redirect ke halaman cetak karcis masuk 
        return redirect()->route('petugas.print', $transaksi->id_parkir); 
    } 
 
    // 4. Halaman Konfirmasi Keluar (Hitung Biaya) 
    public function checkout($id_parkir) 
    { 
        $transaksi = Transaksi::with(['kendaraan', 'tarif'])->findOrFail($id_parkir); 
         
        // Hitung Durasi 
        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk); 
        $waktuKeluar = now(); 
         
        // Hitung selisih jam (pembulatan ke atas, misal 1 jam 5 menit dihitung 2 jam) 
        // Jika kurang dari 1 jam, dihitung 1 jam. 
        $durasi = $waktuMasuk->diffInHours($waktuKeluar); 
        if ($waktuMasuk->diffInMinutes($waktuKeluar) % 60 > 0 || $durasi == 0) { 
            $durasi++;  
        } 
 
        $biaya = $durasi * $transaksi->tarif->tarif_per_jam; 
 
        return view('petugas.checkout', compact('transaksi', 'durasi', 'biaya', 'waktuKeluar')); 
    } 
 
    // 5. Proses Simpan Keluar (Finalisasi) 
    public function processExit(Request $request, $id_parkir) 
    { 
        $transaksi = Transaksi::findOrFail($id_parkir); 
 
        $transaksi->update([ 
            'waktu_keluar' => now(), 
            'durasi_jam' => $request->durasi, 
            'biaya_total' => $request->biaya,
            'status' => 'keluar'
        ]);
         // Kurangi Kapasitas Area 
        if($transaksi->id_area) { 
            AreaParkir::where('id_area', $transaksi->id_area)->decrement('terisi'); 
        } 
 
        return redirect()->route('petugas.print', $transaksi->id_parkir)->with('success', 'Transaksi Selesai'); 
    } 
 
    // 6. Tampilan Cetak (Struk Masuk & Keluar sama, beda isi) 
    public function printReceipt($id_parkir) 
    { 
        $transaksi = Transaksi::with(['kendaraan', 'tarif', 'user'])->findOrFail($id_parkir); 
        return view('petugas.print', compact('transaksi')); 
    } 
}