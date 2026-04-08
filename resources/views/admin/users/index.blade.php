@extends('layouts.master') 
@section('title', 'Kelola User') 
 
@section('content') 
<div class="card"> 
    <div class="card-header d-flex justify-content-between align-items-center"> 
        <h5>Daftar Pengguna</h5> 
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">Tambah User</a> 
    </div> 
    <div class="card-body"> 
        <table class="table table-bordered table-striped"> 
            <thead> 
                <tr> 
                    <th>No</th> 
                    <th>Nama Lengkap</th> 
                    <th>Username</th> 
                    <th>Role</th> 
                    <th>Status</th> 
                    <th>Aksi</th> 
                </tr> 
            </thead> 
            <tbody> 
                @foreach($users as $u) 
                <tr> 
                    <td>{{ $loop->iteration }}</td> 
                    <td>{{ $u->nama_lengkap }}</td> 
                    <td>{{ $u->username }}</td> 
                    <td><span class="badge bg-info">{{ ucfirst($u->role) }}</span></td> 
                    <td> 
                        @if($u->status_aktif)  
                            <span class="badge bg-success">Aktif</span> 
                        @else  
                            <span class="badge bg-danger">Non-Aktif</span> 
                        @endif 
                    </td> 
                    <td> 
                        <a href="{{ route('users.edit', $u->id_user) }}" class="btn btn-warning btn-sm">Edit</a> 
                        <form action="{{ route('users.destroy', $u->id_user) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')"> 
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