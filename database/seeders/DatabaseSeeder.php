<?php
namespace Database\Seeders;
use App\Models\AreaParkir;
use App\Models\Tarif;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run() 
    { 
         // 1. Admin 
        User::create([ 
            'nama_lengkap' => 'Administrator Sistem', 
            'username' => 'admin', 
            'password' => Hash::make('password'), 
            'role' => 'admin', 
            'status_aktif' => 1 
        ]); 
 
        // 2. Petugas 
        User::create([ 
            'nama_lengkap' => 'Budi Petugas', 
            'username' => 'petugas', 
            'password' => Hash::make('password'), 
            'role' => 'petugas', 
            'status_aktif' => 1 
        ]); 
 
        // 3. Owner 
        User::create([ 
            'nama_lengkap' => 'Bapak Pemilik', 
            'username' => 'owner',
            'password' => Hash::make('password'), 
            'role' => 'owner', 
            'status_aktif' => 1 
        ]); 
 
        // 4. Data Tarif Dasar 
        Tarif::create(['jenis_kendaraan' => 'motor', 'tarif_per_jam' => 2000]); 
        Tarif::create(['jenis_kendaraan' => 'mobil', 'tarif_per_jam' => 5000]); 
         
        // 5. Area Parkir 
        AreaParkir::create(['nama_area' => 'Lantai Dasar', 'kapasitas' => 50, 'terisi' => 0]); 
    }
}