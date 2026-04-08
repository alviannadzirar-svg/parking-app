@extends('layouts.master') 
@section('title', 'Tambah Kendaraan') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-8"> 
        <div class="card"> 
            <div class="card-header bg-primary text-white"> 
                <strong>Tambah Data Kendaraan Baru</strong> 
            </div> 
            <div class="card-body"> 
                <form action="{{ route('kendaraan.store') }}" method="POST"> 
                    @csrf 
 
                    <div class="row"> 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Plat Nomor</label> 
                            <input type="text" name="plat_nomor" class="form-control text-uppercase @error('plat_nomor') is-invalid @enderror"  
                                   value="{{ old('plat_nomor') }}" placeholder="Contoh: D 1234 ABC" required autofocus> 
                            <div class="form-text">Tanpa spasi atau gunakan spasi standar.</div> 
                            @error('plat_nomor') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror 
                        </div> 
 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Jenis Kendaraan</label> 
                            <select name="jenis_kendaraan" class="form-select @error('jenis_kendaraan') is-invalid @enderror" required> 
                                <option value="" disabled selected>-- Pilih Jenis --</option> 
                                <option value="motor" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Motor</option> 
                                <option value="mobil" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option> 
                                <option value="lainnya" {{ old('jenis_kendaraan') == 'lainnya' ? 'selected' : '' }}>Lainnya (Bus/Truk)</option> 
                            </select> 
                            @error('jenis_kendaraan') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror 
                        </div> 
                    </div> 
 
                    <div class="row"> 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Warna Kendaraan</label> 
                            <input type="text" name="warna" class="form-control @error('warna') is-invalid @enderror"  
                                   value="{{ old('warna') }}" placeholder="Contoh: Hitam Metalik"> 
                        </div> 
 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Nama Pemilik (Opsional)</label>
                             <input type="text" name="pemilik" class="form-control @error('pemilik') is-invalid @enderror"  value="{{ old('pemilik') }}" placeholder="Nama pemilik (jika member)"> 
                        </div> 
                    </div> 
 
                    <div class="d-flex justify-content-between mt-4"> 
                        <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Kembali</a> 
                        <button type="submit" class="btn btn-primary">Simpan Data</button> 
                    </div> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection