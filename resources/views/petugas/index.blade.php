@extends('layouts.master') 
@section('title', 'Transaksi Parkir') 
 
@section('content') 
<div class="card"> 
    <div class="card-header d-flex justify-content-between align-items-center"> 
        <h5>Kendaraan Sedang Parkir</h5> 
        <a href="{{ route('petugas.entry') }}" class="btn btn-success"> 
            <i class="bi bi-plus-circle"></i> Kendaraan Masuk Baru 
        </a> 
    </div> 
    <div class="card-body"> 
        @if(session('error')) 
            <div class="alert alert-danger">{{ session('error') }}</div> 
        @endif 
 
        <table class="table table-bordered table-hover"> 
            <thead> 
                <tr> 
                    <th>No Tiket</th> 
                    <th>Plat Nomor</th> 
                    <th>Jenis</th> 
                    <th>Jam Masuk</th> 
                    <th>Area</th> 
                    <th>Aksi</th> 
                </tr> 
            </thead> 
            <tbody> 
                @foreach($transaksi as $t) 
                <tr> 
                    <td>#{{ $t->id_parkir }}</td> 
                    <td><strong class="text-uppercase">{{ $t->kendaraan->plat_nomor }}</strong></td> 
                    <td>{{ ucfirst($t->tarif->jenis_kendaraan ?? '-') }}</td> 
                    <td>{{ $t->waktu_masuk }}</td> 
                    <td>{{ $t->area->nama_area ?? '-' }}</td> 
                    <td> 
                        <a href="{{ route('petugas.checkout', $t->id_parkir) }}" class="btn btn-danger btn-sm"> 
                            Proses Keluar 
                        </a> 
                        <a href="{{ route('petugas.print', $t->id_parkir) }}" target="_blank" class="btn btn-secondary btn-sm"> 
                            Cetak Tiket 
                        </a> 
                    </td> 
                </tr> 
                @endforeach 
            </tbody> 
        </table> 
    </div> 
</div> 
@endsection