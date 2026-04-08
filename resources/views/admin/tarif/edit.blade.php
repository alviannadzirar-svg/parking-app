@extends('layouts.master') 
@section('title', 'Edit Tarif Parkir') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-6"> 
        <div class="card"> 
            <div class="card-header bg-warning text-dark"> 
                <strong>Edit Tarif: {{ ucfirst($tarif->jenis_kendaraan) }}</strong> 
            </div> 
            <div class="card-body"> 
                <form action="{{ route('tarif.update', $tarif->id_tarif) }}" method="POST"> 
                    @csrf 
                    @method('PUT') <div class="mb-3"> 
                        <label class="form-label">Jenis Kendaraan</label> 
                        <select class="form-select" disabled> 
                            <option value="motor" {{ $tarif->jenis_kendaraan == 'motor' ? 'selected' : '' }}>Motor</option> 
                            <option value="mobil" {{ $tarif->jenis_kendaraan == 'mobil' ? 'selected' : '' }}>Mobil</option> 
                            <option value="lainnya" {{ $tarif->jenis_kendaraan == 'lainnya' ? 'selected' : '' }}>Lainnya</option> 
                        </select> 
                        <input type="hidden" name="jenis_kendaraan" value="{{ $tarif->jenis_kendaraan }}"> 
                        <div class="form-text text-muted">Jenis kendaraan tidak dapat diubah, hapus dan buat baru jika salah.</div> 
                    </div> 
 
                    <div class="mb-3"> 
                        <label class="form-label">Tarif Per Jam (Rp)</label> 
                        <div class="input-group"> 
                            <span class="input-group-text">Rp</span> 
                            <input type="number" name="tarif_per_jam" class="form-control @error('tarif_per_jam') is-invalid @enderror"  
                                   value="{{ old('tarif_per_jam', $tarif->tarif_per_jam) }}" min="0" required> 
                        </div> 
                        @error('tarif_per_jam') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div>
                     <div class="d-flex justify-content-between mt-4"> 
                        <a href="{{ route('tarif.index') }}" class="btn btn-secondary">Kembali</a> 
                        <button type="submit" class="btn btn-primary">Update Tarif</button> 
                    </div> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection 