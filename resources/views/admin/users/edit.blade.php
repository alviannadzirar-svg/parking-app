@extends('layouts.master') 
@section('title', 'Edit User') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-8"> 
        <div class="card"> 
            <div class="card-header bg-warning text-dark"> 
                <strong>Edit Data User: {{ $user->username }}</strong> 
            </div> 
            <div class="card-body"> 
                <form action="{{ route('users.update', $user->id_user) }}" method="POST"> 
                    @csrf 
                    @method('PUT') <div class="mb-3"> 
                        <label class="form-label">Nama Lengkap</label> 
                        <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"  
                               value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required> 
                        @error('nama_lengkap') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div> 
 
                    <div class="mb-3"> 
                        <label class="form-label">Username</label> 
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"  
                               value="{{ old('username', $user->username) }}" required> 
                        @error('username') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div> 
 
                    <div class="mb-3"> 
                        <label class="form-label">Password</label> 
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"> 
                        <div class="form-text text-muted"> 
                            <i class="bi bi-info-circle"></i> Kosongkan jika tidak ingin mengganti password. 
                        </div> 
                        @error('password') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div> 
 
                    <div class="row"> 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Role (Hak Akses)</label> 
                            <select name="role" class="form-select" required> 
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option> 
                                <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option> 
                                <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option> 
                            </select> 
                        </div> 
 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Status Akun</label> 
                            <select name="status_aktif" class="form-select" required> 
                                <option value="1" {{ $user->status_aktif == 1 ? 'selected' : '' }}>Aktif</option> 
                                <option value="0" {{ $user->status_aktif == 0 ? 'selected' : '' }}>NonAktif (Banned)</option> 
                            </select> 
                        </div> 
                    </div> 
 
                    <div class="d-flex justify-content-between mt-4"> 
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a> 
                        <button type="submit" class="btn btn-primary">Update Data</button>
                    </div> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection