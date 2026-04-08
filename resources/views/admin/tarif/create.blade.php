@extends('layouts.master') 
@section('title', 'Tambah Tarif Parkir') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-6"> 
        <div class="card"> 
            <div class="card-header bg-primary text-white"> 
                <strong>Tambah Tarif Baru</strong> 
            </div> 
            <div class="card-body"> 
                <form action="{{ route('tarif.store') }}" method="POST"> 
                    @csrf 
 
                    <div class="mb-3"> 
                        <label class="form-label">Jenis Kendaraan</label> 
                        <select name="jenis_kendaraan" class="form-select @error('jenis_kendaraan') is-invalid @enderror" required> 
                            <option value="" disabled selected>-- Pilih Jenis --</option> 
                             <option value="motor" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Motor</option> 
                            <option value="mobil" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option> 
                            <option value="lainnya" {{ old('jenis_kendaraan') == 'lainnya' ? 'selected' : '' }}>Lainnya (Truk/Bus)</option> 
                        </select> 
                        @error('jenis_kendaraan') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div> 
 
                    <div class="mb-3"> 
                        <label class="form-label">Tarif Per Jam (Rp)</label> 
                        <div class="input-group"> 
                            <span class="input-group-text">Rp</span> 
                            <input type="number" name="tarif_per_jam" class="form-control @error('tarif_per_jam') is-invalid @enderror"  
                                   value="{{ old('tarif_per_jam') }}" placeholder="Contoh: 2000" min="0" required> 
                        </div> 
                        <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div> 
                        @error('tarif_per_jam') 
                            <div class="invalid-feedback">{{ $message }}</div> 
                        @enderror 
                    </div> 
 
                    <div class="d-flex justify-content-between mt-4"> 
                        <a href="{{ route('tarif.index') }}" class="btn btn-secondary">Kembali</a> 
                        <button type="submit" class="btn btn-primary">Simpan Tarif</button> 
                    </div> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection
