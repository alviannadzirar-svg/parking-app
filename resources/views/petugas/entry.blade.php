@extends('layouts.master') 
@section('title', 'Kendaraan Masuk') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-6"> 
        <div class="card"> 
            <div class="card-header bg-success text-white">Input Kendaraan Masuk</div> 
            <div class="card-body"> 
                <form action="{{ route('petugas.store-entry') }}" method="POST"> 
                    @csrf 
                    <div class="mb-3"> 
                        <label>Plat Nomor</label> 
                        <input type="text" name="plat_nomor" class="form-control form-control-lg text-uppercase" placeholder="D 1234 ABC" required autofocus> 
                    </div> 
 
                    <div class="mb-3"> 
                        <label>Jenis Kendaraan / Tarif</label> 
                        <select name="id_tarif" class="form-select" required> 
                            @foreach($tarifs as $t) 
                                <option value="{{ $t->id_tarif }}"> 
                                    {{ ucfirst($t->jenis_kendaraan) }} - Rp {{ number_format($t->tarif_per_jam) }}/jam 
                                </option> 
                            @endforeach 
                        </select> 
                    </div> 
 
                    <div class="mb-3"> 
                        <label>Area Parkir</label> 
                        <select name="id_area" class="form-select" required> 
                            @foreach($areas as $a) 
                                <option value="{{ $a->id_area }}"> 
                                    {{ $a->nama_area }} (Sisa: {{ $a->kapasitas - $a->terisi }}) 
                                </option> 
                            @endforeach 
                        </select> 
                    </div> 
 
                    <button type="submit" class="btn btn-primary w-100 btn-lg">Simpan & Cetak Tiket</button> 
                    <a href="{{ route('transaksi.index') }}" class="btn btn-link w-100 mt-2">Batal</a> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection