<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\User; 
use App\Models\LogAktivitas; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Auth; 
 
class UserController extends Controller 
{ 
    public function index() 
    { 
        $users = User::all(); 
        return view('admin.users.index', compact('users')); 
    } 
 
    public function create() 
    { 
        return view('admin.users.create'); 
    } 
 
    public function store(Request $request) 
    { 
        $request->validate([
             'nama_lengkap' => 'required', 
            'username' => 'required|unique:tb_user,username', 
            'password' => 'required|min:4', 
            'role' => 'required', 
        ]); 
 
        $user = User::create([ 
            'nama_lengkap' => $request->nama_lengkap, 
            'username' => $request->username, 
            'password' => Hash::make($request->password), 
            'role' => $request->role, 
            'status_aktif' => 1 
        ]); 
 
        // Catat Log 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Menambahkan user baru: ' . $user->username, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan'); 
    } 
 
    public function edit($id) 
    { 
        $user = User::findOrFail($id); 
        return view('admin.users.edit', compact('user')); 
    } 
 
    public function update(Request $request, $id) 
    { 
        $user = User::findOrFail($id); 
         
        $request->validate([ 
            'nama_lengkap' => 'required', 
            'username' => 'required|unique:tb_user,username,'.$id.',id_user', 
            'role' => 'required', 
        ]); 
 
        $data = [ 
            'nama_lengkap' => $request->nama_lengkap, 
            'username' => $request->username, 
            'role' => $request->role, 
            'status_aktif' => $request->status_aktif 
        ]; 
 
        // Update password hanya jika diisi 
        if ($request->filled('password')) { 
            $data['password'] = Hash::make($request->password); 
        } 
 
        $user->update($data); 
 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Mengupdate data user: ' . $user->username, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui'); 
    } 
 
    public function destroy($id) 
    { 
        $user = User::findOrFail($id); 
        $username = $user->username; 
        $user->delete(); 
 
        LogAktivitas::create([ 
            'id_user' => Auth::user()->id_user, 
            'aktivitas' => 'Menghapus user: ' . $username, 
            'waktu_aktivitas' => now() 
        ]); 
 
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus'); 
    } 
}