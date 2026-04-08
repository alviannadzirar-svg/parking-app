@extends('layouts.master')
@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total User</h5>
                <p class="card-text fs-4">{{ \App\Models\User::count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Kendaraan Terparkir</h5>
                <p class="card-text fs-4">{{ \App\Models\Transaksi::where('status', 'masuk')->count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info">
    Selamat datang, Admin! Gunakan menu di samping kiri untuk mengelola data master.
</div>
@endsection