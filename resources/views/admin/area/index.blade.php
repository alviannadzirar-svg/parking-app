@extends('layouts.master') 
@section('title', 'Kelola Area Parkir') 
 
@section('content') 
<div class="card"> 
    <div class="card-header d-flex justify-content-between"> 
        <h5>Daftar Area Parkir</h5> 
        <a href="{{ route('area.create') }}" class="btn btn-primary btn-sm">Tambah Area</a> 
    </div> 
    <div class="card-body"> 
        <table class="table table-bordered"> 
            <thead> 
                <tr> 
                    <th>No</th> 
                    <th>Nama Area</th> 
                    <th>Kapasitas</th> 
                    <th>Terisi</th> 
                    <th>Tersedia</th> 
                    <th>Aksi</th> 
                </tr> 
            </thead> 
            <tbody> 
                @foreach($area as $a) 
                <tr> 
                    <td>{{ $loop->iteration }}</td> 
                    <td>{{ $a->nama_area }}</td> 
                    <td>{{ $a->kapasitas }}</td> 
                    <td>{{ $a->terisi }}</td> 
                    <td>{{ $a->kapasitas - $a->terisi }}</td> 
                    <td> 
                        <a href="{{ route('area.edit', $a->id_area) }}" class="btn btn-warning btn-sm">Edit</a> 
                        <form action="{{ route('area.destroy', $a->id_area) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus area ini?')"> 
                            @csrf @method('DELETE') 
                            <button class="btn btn-danger btn-sm">Hapus</button>
                             </form> 
                    </td> 
                </tr> 
                @endforeach 
            </tbody> 
        </table> 
    </div> 
</div> 
@endsection