<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarif;
use Carbon\Carbon;
use App\Models\Transaksi;

class OwnerController extends Controller
{
    public function index(Request$request) {
        // 1. Ambil input tanggal dari user, default ke hari ini jika kosong 
        $startDate = $request->input('start_date', date('Y-m-d')); 
        $endDate = $request->input('end_date', date('Y-m-d')); 
 
        // 2. Query Transaksi yang sudah SELESAI ('keluar') 
        // Kita filter berdasarkan waktu_keluar karena disitulah uang diterima 
        $laporan = Transaksi::where('status', 'keluar') 
                    ->whereDate('waktu_keluar', '>=', $startDate) 
                    ->whereDate('waktu_keluar', '<=', $endDate) 
                    ->with(['kendaraan', 'tarif', 'user']) // Load relasi agar efisien 
                    ->orderBy('waktu_keluar', 'desc') 
                    ->get(); 
 
        // 3. Hitung Total Pendapatan 
        $totalPendapatan = $laporan->sum('biaya_total'); 
        $totalKendaraan = $laporan->count(); 
 
        return view('owner.laporan', compact('laporan', 'startDate', 'endDate', 'totalPendapatan', 'totalKendaraan')); 
    }
     // Opsional: Method untuk cetak PDF/Print Laporan 
    public function print(Request $request) 
    { 
        $startDate = $request->input('start_date'); 
        $endDate = $request->input('end_date'); 
 
        $laporan = Transaksi::where('status', 'keluar') 
                    ->whereDate('waktu_keluar', '>=', $startDate) 
                    ->whereDate('waktu_keluar', '<=', $endDate) 
                    ->get(); 
 
        return view('owner.print_laporan', compact('laporan', 'startDate', 'endDate')); 
    } 
}
