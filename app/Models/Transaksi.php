<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model 
{ 
    protected $table = 'tb_transaksi'; 
    protected $primaryKey = 'id_parkir'; // Sesuai diagram 
    protected $guarded = []; 
 
    // Relasi 
    public function kendaraan() { 
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan'); 
    } 
 
    public function user() { // Petugas 
        return $this->belongsTo(User::class, 'id_user', 'id_user'); 
    } 
     
    public function tarif() { 
        return $this->belongsTo(Tarif::class, 'id_tarif', 'id_tarif'); 
    } 
 
    public function area() { 
        return $this->belongsTo(AreaParkir::class, 'id_area', 'id_area'); 
    } 
} 