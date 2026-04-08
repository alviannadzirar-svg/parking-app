@extends('layouts.master') 
@section('title', 'Log Aktivitas') 
 
@section('content') 
<div class="card"> 
    <div class="card-header">Log Aktivitas Sistem</div> 
    <div class="card-body"> 
        <table class="table table-sm table-striped"> 
            <thead> 
                <tr> 
                    <th>Waktu</th> 
                    <th>User</th> 
                    <th>Aktivitas</th> 
                </tr> 
            </thead> 
            <tbody> 
                @foreach($logs as $log) 
                <tr> 
                    <td>{{ $log->waktu_aktivitas }}</td> 
                    <td>{{ $log->user->nama_lengkap }} ({{ $log->user->role }})</td> 
                    <td>{{ $log->aktivitas }}</td> 
                </tr> 
                @endforeach 
            </tbody> 
        </table> 
        {{ $logs->links() }} 
    </div> 
</div> 
@endsection