@extends('layouts.master') 
@section('title', 'Edit Data Kendaraan') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-8"> 
        <div class="card"> 
            <div class="card-header bg-warning text-dark"> 
                <strong>Edit Kendaraan: {{ $kendaraan->plat_nomor }}</strong> 
            </div> 
            <div class="card-body"> 
                <form action="{{ route('kendaraan.update', $kendaraan->id_kendaraan) }}" method="POST"> 
                    @csrf 
                    @method('PUT') <div class="row"> 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Plat Nomor</label> 
                            <input type="text" name="plat_nomor" class="form-control text-uppercase @error('plat_nomor') is-invalid @enderror"  
                                   value="{{ old('plat_nomor', $kendaraan->plat_nomor) }}" required> 
                            @error('plat_nomor') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror 
                        </div> 
 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Jenis Kendaraan</label> 
                            <select name="jenis_kendaraan" class="form-select @error('jenis_kendaraan') is-invalid @enderror" required> 
                                <option value="motor" {{ $kendaraan->jenis_kendaraan == 'motor' ? 'selected' : '' }}>Motor</option> 
                                <option value="mobil" {{ $kendaraan->jenis_kendaraan == 'mobil' ? 'selected' : '' }}>Mobil</option> 
                                <option value="lainnya" {{ $kendaraan->jenis_kendaraan == 'lainnya' ? 'selected' : '' }}>Lainnya</option> 
                            </select> 
                            @error('jenis_kendaraan') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror 
                        </div> 
                    </div> 
 
                    <div class="row"> 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Warna Kendaraan</label> 
                            <input type="text" name="warna" class="form-control"  
                                   value="{{ old('warna', $kendaraan->warna) }}" placeholder="Contoh: Hitam, Putih"> 
                        </div> 
 
                        <div class="col-md-6 mb-3"> 
                            <label class="form-label">Nama Pemilik (Opsional)</label> 
                            <input type="text" name="pemilik" class="form-control"  
                                   value="{{ old('pemilik', $kendaraan->pemilik) }}" placeholder="Nama pemilik jika member"> 
                        </div> 
                    </div> 
 
                    <div class="alert alert-info py-2"> 
                        <small><i class="bi bi-info-circle"></i> Mengubah data ini akan memperbarui data master, namun riwayat transaksi lama tetap tercatat.</small> 
                    </div> 
 
                    <div class="d-flex justify-content-between mt-4"></div>
                     <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Kembali</a> 
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button> 
                    </div> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection 