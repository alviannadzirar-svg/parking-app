@extends('layouts.master') 
@section('title', 'Tambah Area Parkir') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-6"> 
        <div class="card"> 
            <div class="card-header bg-primary text-white"> 
                <strong>Tambah Area Parkir Baru</strong> 
            </div> 
            <div class="card-body"> 
                <form action="{{ route('area.store') }}" method="POST"> 
                    @csrf 
 
                    <div class="mb-3"> 
                        <label class="form-label">Nama Area / Lantai</label> 
                        <input type="text" name="nama_area" class="form-control @error('nama_area') is-invalid @enderror"  
                               placeholder="Contoh: Lantai 1, Basement, VIP" value="{{ old('nama_area') }}" required> 
                        @error('nama_area') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div> 
 
                    <div class="mb-3"> 
                        <label class="form-label">Kapasitas (Slot)</label> 
                        <input type="number" name="kapasitas" class="form-control @error('kapasitas') is-invalid @enderror"  
                               placeholder="Contoh: 50" min="1" value="{{ old('kapasitas') }}" required> 
                        <div class="form-text">Jumlah maksimal kendaraan yang bisa ditampung.</div> 
                        @error('kapasitas') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div> 
 
                    <div class="d-flex justify-content-between mt-4"> 
                        <a href="{{ route('area.index') }}" class="btn btn-secondary">Kembali</a> 
                        <button type="submit" class="btn btn-primary">Simpan Area</button> 
                    </div> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection