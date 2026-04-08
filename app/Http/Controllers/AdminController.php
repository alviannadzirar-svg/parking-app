<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\LogAktivitas; // Import model 
 
class AdminController extends Controller 
{ 
    public function index() { 
        return view('admin.dashboard'); 
    } 
 
    public function logs() { 
        // Ambil log urut dari yang terbaru, beserta data user-nya 
        $logs = LogAktivitas::with('user')->orderBy('waktu_aktivitas', 'desc')->paginate(20); 
        return view('admin.logs', compact('logs')); 
    } 
}