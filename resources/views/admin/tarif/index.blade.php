@extends('layouts.master') 
@section('title', 'Kelola Tarif') 
 
@section('content') 
<div class="card"> 
    <div class="card-header d-flex justify-content-between"> 
        <h5>Daftar Tarif Parkir</h5> 
        <a href="{{ route('tarif.create') }}" class="btn btn-primary btn-sm">Tambah Tarif</a> 
    </div> 
    <div class="card-body"> 
        <table class="table table-bordered"> 
            <thead> 
                <tr> 
                    <th>No</th> 
                    <th>Jenis Kendaraan</th> 
                    <th>Tarif Per Jam</th> 
                    <th>Aksi</th> 
                </tr> 
            </thead> 
            <tbody> 
                @foreach($tarif as $t) 
                <tr> 
                    <td>{{ $loop->iteration }}</td> 
                    <td>{{ ucfirst($t->jenis_kendaraan) }}</td> 
                    <td>Rp {{ number_format($t->tarif_per_jam, 0, ',', '.') }}</td> 
                    <td> 
                        <a href="{{ route('tarif.edit', $t->id_tarif) }}" class="btn btn-warning btn
sm">Edit</a> 
                        <form action="{{ route('tarif.destroy', $t->id_tarif) }}" method="POST" class="d
inline" onsubmit="return confirm('Hapus tarif ini?')"> 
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