<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Struk Parkir #{{ $transaksi->id_parkir }}</title> 
    <style> 
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 58mm; margin: 0; padding: 
10px; } 
        .center { text-align: center; } 
        .divider { border-top: 1px dashed #000; margin: 5px 0; } 
        .bold { font-weight: bold; } 
    </style> 
</head> 
<body onload="window.print()"> 
    <div class="center"> 
        <h3 style="margin:0;">E-PARKING</h3> 
        <p style="margin:0;">Jl. Contoh No. 123</p> 
    </div> 
     
    <div class="divider"></div> 
     
    <div> 
        Tiket: #{{ $transaksi->id_parkir }}<br> 
        Plat : <span class="bold">{{ $transaksi->kendaraan->plat_nomor }}</span><br> 
        Masuk: {{ $transaksi->waktu_masuk }}<br> 
        @if($transaksi->status == 'keluar') 
        Keluar: {{ $transaksi->waktu_keluar }}<br> 
        Durasi: {{ $transaksi->durasi_jam }} Jam<br> 
        @endif 
        Petugas: {{ $transaksi->user->nama_lengkap }} 
    </div> 
 
    <div class="divider"></div> 
 
    @if($transaksi->status == 'keluar') 
        <div class="center"> 
            <h2 style="margin:5px 0;">Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}</h2> 
            <p>TERIMA KASIH</p> 
        </div> 
    @else 
        <div class="center"> 
            <p class="bold">HARAP SIMPAN TIKET INI</p> 
            <p>Denda tiket hilang Rp 10.000</p> 
        </div> 
    @endif 
     
    <div class="center" style="margin-top: 20px;"> 
        <a href="{{ route('transaksi.index') }}" onclick="window.close()">[Kembali]</a> 
    </div> 
</body> 
</html>