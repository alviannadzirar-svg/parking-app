<?php 
 
namespace App\Models; 
 
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable; 
 
class User extends Authenticatable 
{ 
    use Notifiable; 
 
    protected $table = 'tb_user';        // Nama tabel custom 
    protected $primaryKey = 'id_user';   // Primary Key custom 
 
    protected $fillable = [ 
        'nama_lengkap', 
        'username', 
        'password', 
        'role', 
        'status_aktif' 
    ]; 
 
    protected $hidden = [ 
        'password', 
    ]; 
     
    // Relasi (Log Aktivitas) 
    public function logs() { 
        return $this->hasMany(LogAktivitas::class, 'id_user'); 
    } 
} 