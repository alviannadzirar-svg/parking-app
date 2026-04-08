<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up() 
    { 
        // 1. Tabel User (tb_user) 
        Schema::create('tb_user', function (Blueprint $table) { 
            $table->integer('id_user')->autoIncrement(); // Primary Key 
            $table->string('nama_lengkap', 50); 
            $table->string('username', 50)->unique(); 
            $table->string('password', 100); 
            $table->enum('role', ['admin', 'petugas', 'owner']); 
            $table->tinyInteger('status_aktif')->default(1); 
            $table->timestamps(); 
        }); 
 
        // 2. Tabel Tarif (tb_tarif) 
        Schema::create('tb_tarif', function (Blueprint $table) { 
            $table->integer('id_tarif')->autoIncrement(); 
            $table->enum('jenis_kendaraan', ['motor', 'mobil', 'lainnya']); 
            $table->decimal('tarif_per_jam', 10, 0); // Decimal sesuai gambar 
            $table->timestamps(); 
        }); 
 
        // 3. Tabel Area Parkir (tb_area_parkir) 
        Schema::create('tb_area_parkir', function (Blueprint $table) { 
            $table->integer('id_area')->autoIncrement(); 
            $table->string('nama_area', 50); 
            $table->integer('kapasitas'); 
            $table->integer('terisi')->default(0); 
            $table->timestamps(); 
        }); 
 
        // 4. Tabel Kendaraan (tb_kendaraan) 
        Schema::create('tb_kendaraan', function (Blueprint $table) { 
            $table->integer('id_kendaraan')->autoIncrement(); 
            $table->string('plat_nomor', 15); 
            $table->string('jenis_kendaraan', 20); // Varchar sesuai gambar 
            $table->string('warna', 20)->nullable(); 
            $table->string('pemilik', 100)->nullable(); 
             
            // Relasi ke user (opsional jika maksudnya user member) 
            $table->integer('id_user')->nullable();  
            $table->foreign('id_user')->references('id_user')->on('tb_user')->onDelete('set null'); 
             
            $table->timestamps(); 
        }); 
 
        // 5. Tabel Transaksi (tb_transaksi) 
        Schema::create('tb_transaksi', function (Blueprint $table) { 
            $table->integer('id_parkir')->autoIncrement(); // Primary Key
             // Foreign Keys
            $table->integer('id_kendaraan'); 
            $table->integer('id_tarif')->nullable(); 
            $table->integer('id_user'); // Petugas yang melayani 
            $table->integer('id_area')->nullable(); 
 
            $table->dateTime('waktu_masuk'); 
            $table->dateTime('waktu_keluar')->nullable(); 
            $table->integer('durasi_jam')->default(0); 
            $table->decimal('biaya_total', 10, 0)->default(0); 
            $table->enum('status', ['masuk', 'keluar'])->default('masuk'); 
             
            $table->timestamps(); 
 
            // Definisi Relasi Foreign Key 
            $table->foreign('id_kendaraan')->references('id_kendaraan')->on('tb_kendaraan'); 
            $table->foreign('id_tarif')->references('id_tarif')->on('tb_tarif'); 
            $table->foreign('id_user')->references('id_user')->on('tb_user'); 
            $table->foreign('id_area')->references('id_area')->on('tb_area_parkir'); 
        }); 
        // 6. Tabel Log Aktivitas (tb_log_aktivitas) 
        Schema::create('tb_log_aktivitas', function (Blueprint $table) { 
            $table->integer('id_log')->autoIncrement(); 
            $table->integer('id_user'); 
            $table->string('aktivitas', 100); 
            $table->dateTime('waktu_aktivitas')->useCurrent(); // Default current timestamp 
             
            $table->foreign('id_user')->references('id_user')->on('tb_user')->onDelete('cascade'); 
        }); 
    } 
 
    public function down() 
    { 
        // Drop urutan terbalik agar tidak error constraint 
        Schema::dropIfExists('tb_log_aktivitas'); 
        Schema::dropIfExists('tb_transaksi'); 
        Schema::dropIfExists('tb_kendaraan'); 
        Schema::dropIfExists('tb_area_parkir'); 
        Schema::dropIfExists('tb_tarif'); 
        Schema::dropIfExists('tb_user'); 
    } 
}; 