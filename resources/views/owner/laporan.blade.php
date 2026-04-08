 Buatlah file UI tampilan laporan blade pada resources\views\owner\laporan.blade.php 
@extends('layouts.master') 
@section('title', 'Laporan Pendapatan') 
 
@section('content') 
<div class="card mb-4"> 
    <div class="card-header bg-primary text-white">Filter Laporan</div> 
    <div class="card-body"> 
        <form action="{{ route('owner.dashboard') }}" method="GET" class="row g-3 align-items-end"> 
            <div class="col-md-4"> 
                <label class="form-label">Dari Tanggal</label> 
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}"> 
            </div> 
            <div class="col-md-4"> 
                <label class="form-label">Sampai Tanggal</label> 
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}"> 
            </div> 
            <div class="col-md-4"> 
                <button type="submit" class="btn btn-primary w-100">Tampilkan Data</button> 
            </div> 
        </form> 
    </div> 
</div> 
 
<div class="row mb-3"> 
    <div class="col-md-6"> 
        <div class="card text-white bg-success"> 
            <div class="card-body text-center"> 
                <h5 class="card-title">Total Pendapatan</h5> 
                <h2 class="fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2> 
                <p class="card-text">Periode: {{ $startDate }} s/d {{ $endDate }}</p> 
            </div> 
        </div> 
    </div> 
    <div class="col-md-6"> 
        <div class="card text-white bg-info"> 
            <div class="card-body text-center"> 
                <h5 class="card-title">Total Transaksi</h5> 
                <h2 class="fw-bold">{{ $totalKendaraan }} Kendaraan</h2> 
                <p class="card-text">Sudah keluar & bayar</p> 
            </div> 
        </div>
         </div> 
</div> 
 
<div class="card"> 
    <div class="card-header d-flex justify-content-between"> 
        <h5>Rincian Transaksi</h5> 
        <a href="{{ route('owner.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn btn-secondary btn-sm"> 
            <i class="bi bi-printer"></i> Cetak Laporan 
        </a> 
    </div> 
    <div class="card-body"> 
        <table class="table table-bordered table-striped table-sm"> 
            <thead> 
                <tr> 
                    <th>No</th> 
                    <th>Waktu Keluar</th> 
                    <th>Plat Nomor</th> 
                    <th>Jenis</th> 
                    <th>Durasi</th> 
                    <th>Petugas</th> 
                    <th class="text-end">Biaya</th> 
                </tr> 
            </thead> 
            <tbody> 
                @forelse($laporan as $row) 
                <tr> 
                    <td>{{ $loop->iteration }}</td> 
                    <td>{{ $row->waktu_keluar }}</td> 
                    <td>{{ $row->kendaraan->plat_nomor }}</td> 
                    <td>{{ ucfirst($row->tarif->jenis_kendaraan ?? '-') }}</td> 
                    <td>{{ $row->durasi_jam }} Jam</td> 
                    <td>{{ $row->user->nama_lengkap }}</td> 
                    <td class="text-end">Rp {{ number_format($row->biaya_total, 0, ',', '.') }}</td> 
                </tr> 
                @empty 
                <tr> 
                    <td colspan="7" class="text-center text-muted">Tidak ada data transaksi pada periode ini.</td> 
                </tr> 
                @endforelse 
            </tbody> 
            <tfoot> 
                <tr class="table-active fw-bold"> 
                    <td colspan="6" class="text-end">GRAND TOTAL</td> 
                    <td class="text-end">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td> 
                </tr> 
            </tfoot> 
        </table> 
    </div> 
</div> 
@endsection