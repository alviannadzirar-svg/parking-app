@extends('layouts.master') 
@section('title', 'Data Kendaraan') 
 
@section('content') 
<div class="card"> 
    <div class="card-header d-flex justify-content-between"> 
        <h5>Data Kendaraan</h5> 
        <a href="{{ route('kendaraan.create') }}" class="btn btn-primary btn-sm">Tambah Kendaraan</a> 
    </div> 
    <div class="card-body"> 
        <table class="table table-bordered table-striped"> 
            <thead> 
                <tr> 
                    <th>Plat Nomor</th> 
                    <th>Jenis</th> 
                    <th>Warna</th> 
                    <th>Pemilik</th> 
                    <th>Aksi</th> 
                </tr> 
            </thead> 
            <tbody> 
                @foreach($kendaraan as $k) 
                <tr> 
                    <td>{{ $k->plat_nomor }}</td>
                     <td>{{ ucfirst($k->jenis_kendaraan) }}</td> 
                    <td>{{ $k->warna }}</td> 
                    <td>{{ $k->pemilik ?? '-' }}</td> 
                    <td> 
                        <a href="{{ route('kendaraan.edit', $k->id_kendaraan) }}" class="btn btn-warning btn-sm">Edit</a> 
                         
                        <form action="{{ route('kendaraan.destroy', $k->id_kendaraan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data kendaraan {{ $k->plat_nomor }}?');"> 
                            @csrf  
                            @method('DELETE') 
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button> 
                        </form> 
                    </td> 
                </tr> 
                @endforeach 
            </tbody> 
        </table> 
        {{ $kendaraan->links() }} 
    </div> 
</div> 
@endsection