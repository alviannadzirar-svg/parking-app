@extends('layouts.master') 
@section('title', 'Edit Area Parkir') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-6"> 
        <div class="card"> 
            <div class="card-header bg-warning text-dark"> 
                <strong>Edit Area: {{ $area->nama_area }}</strong> 
            </div> 
            <div class="card-body"> 
                <form action="{{ route('area.update', $area->id_area) }}" method="POST"> 
                    @csrf 
                    @method('PUT') <div class="mb-3"> 
                        <label class="form-label">Nama Area / Lantai</label> 
                        <input type="text" name="nama_area" class="form-control @error('nama_area') is-invalid @enderror"  
                               value="{{ old('nama_area', $area->nama_area) }}" required> 
                        @error('nama_area') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div>
                     <div class="mb-3"> 
                        <label class="form-label">Kapasitas (Slot)</label> 
                        <input type="number" name="kapasitas" class="form-control @error('kapasitas') is-invalid @enderror"  
                               value="{{ old('kapasitas', $area->kapasitas) }}" min="1" required> 
                         
                        <div class="alert alert-info mt-2 py-1 px-2 small"> 
                            <i class="bi bi-info-circle"></i> Saat ini terisi: <strong>{{ $area->terisi }}</strong> kendaraan. 
                        </div> 
 
                        @error('kapasitas') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div> 
 
                    <div class="d-flex justify-content-between mt-4"> 
                        <a href="{{ route('area.index') }}" class="btn btn-secondary">Kembali</a> 
                        <button type="submit" class="btn btn-primary">Update Area</button> 
                    </div> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection 