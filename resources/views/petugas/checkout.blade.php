@extends('layouts.master') 
@section('title', 'Checkout Parkir') 
 
@section('content') 
<div class="row justify-content-center"> 
    <div class="col-md-6"> 
        <div class="card border-danger"> 
            <div class="card-header bg-danger text-white">Konfirmasi Keluar</div> 
            <div class="card-body"> 
                <table class="table table-borderless"> 
                    <tr> 
                        <td>No Tiket</td> 
                        <th>#{{ $transaksi->id_parkir }}</th> 
                    </tr> 
                    <tr> 
                        <td>Plat Nomor</td> 
                        <th class="fs-4">{{ $transaksi->kendaraan->plat_nomor }}</th> 
                    </tr> 
                    <tr> 
                        <td>Masuk</td> 
                        <td>{{ $transaksi->waktu_masuk }}</td> 
                    </tr> 
                    <tr> 
                        <td>Keluar</td> 
                        <td>{{ $waktuKeluar }}</td> 
                    </tr> 
                    <tr> 
                        <td>Durasi</td> 
                        <th>{{ $durasi }} Jam</th> 
                    </tr> 
                    <tr class="table-active"> 
                        <td class="fs-4">Total Bayar</td> 
                        <th class="fs-2 text-danger">Rp {{ number_format($biaya, 0, ',', '.') }}</th> 
                    </tr> 
                </table>
                <form action="{{ route('petugas.process-exit', $transaksi->id_parkir) }}" method="POST"> 
                    @csrf 
                    <input type="hidden" name="durasi" value="{{ $durasi }}"> 
                    <input type="hidden" name="biaya" value="{{ $biaya }}"> 
                     
                    <button class="btn btn-success w-100 btn-lg mb-2">Terima Pembayaran & Selesai</button> 
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary w-100">Batal</a> 
                </form> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection