<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>@yield('title') - Aplikasi Parkir</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head> 
<body> 
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark"> 
        <div class="container"> 
            <a class="navbar-brand" href="#">E-Parking System</a> 
            <div class="d-flex"> 
                <span class="navbar-text text-white me-3"> 
                    Login sebagai: <strong>{{ Auth::user()->nama_lengkap }}</strong> ({{ ucfirst(Auth::user()->role) }}) 
                </span> 
                <form action="{{ route('logout') }}" method="POST"> 
                    @csrf 
                    <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button> 
                </form> 
            </div> 
        </div> 
    </nav> 
 
    <div class="container mt-4"> 
        <div class="row"> 
            <div class="col-md-3"> 
                <div class="list-group"> 
                     
                     
                    @if(Auth::user()->role == 'admin') 
                        <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a> 
                        <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action">Kelola User</a> 
                        <a href="{{ route('tarif.index') }}" class="list-group-item list-group-item-action">Kelola Tarif</a> 
                        <a href="{{ route('area.index') }}" class="list-group-item list-group-item-action">Kelola Area Parkir</a> 
                        <a href="{{ route('kendaraan.index') }}" class="list-group-item list-group-item-action">Data Kendaraan</a> 
                        <a href="{{ route('logs.index') }}" class="list-group-item list-group-item-action">Log Aktivitas</a> 
                    @endif 
 
                    @if(Auth::user()->role == 'petugas') 
                        <a href="{{ route('transaksi.index') }}" class="list-group-item list-group-item-action">Transaksi Parkir</a> 
                    @endif 
                     
                    @if(Auth::user()->role == 'owner') 
                        <a href="{{ route('owner.dashboard') }}" class="list-group-item list-group-item-action">Laporan Pendapatan</a> 
                    @endif 
                </div> 
            </div> 
 
            <div class="col-md-9"> 
                @if(session('success')) 
                    <div class="alert alert-success">{{ session('success') }}</div> 
                @endif 
                @yield('content') 
            </div> 
        </div> 
    </div> 
 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
</body> 
</html> 