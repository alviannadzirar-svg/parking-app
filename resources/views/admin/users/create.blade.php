@extends('layouts.master') 
@section('title', 'Tambah User') 
 
@section('content') 
<div class="card"> 
    <div class="card-header">Tambah User Baru</div> 
    <div class="card-body"> 
        <form action="{{ route('users.store') }}" method="POST"> 
            @csrf 
            <div class="mb-3"> 
                <label>Nama Lengkap</label> 
                <input type="text" name="nama_lengkap" class="form-control" required> 
            </div> 
            <div class="mb-3"> 
                <label>Username</label> 
                <input type="text" name="username" class="form-control" required> 
            </div> 
            <div class="mb-3"> 
                <label>Password</label> 
                <input type="password" name="password" class="form-control" required> 
            </div> 
            <div class="mb-3"> 
                <label>Role</label> 
                <select name="role" class="form-select"> 
                    <option value="petugas">Petugas</option> 
                    <option value="admin">Admin</option> 
                    <option value="owner">Owner</option> 
                </select> 
            </div>
             <button class="btn btn-primary">Simpan</button> 
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a> 
        </form> 
    </div> 
</div> 
@endsection 