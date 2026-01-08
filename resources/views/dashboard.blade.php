@extends('layouts.app')

@section('title', 'Dashboard Ekskul')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Ringkasan Sistem Ekskul')

@section('content')
<div class="row">

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Ekskul</h5>
                <h2>{{ $totalEkskul }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Siswa</h5>
                <h2>{{ $totalSiswa }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Guru / Instruktur</h5>
                <h2>{{ $totalGuru }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Pendaftaran</h5>
                <h2>{{ $totalPendaftaran }}</h2>
            </div>
        </div>
    </div>

</div>

<hr>

<div class="alert alert-info mt-3">
    <strong>Catatan:</strong><br>
    • Setiap siswa maksimal memilih <b>4 ekskul</b><br>
    • Jadwal ekskul berlangsung <b>Senin – Jumat</b><br>
    • Absensi dilakukan oleh <b>instruktur</b>
</div>
@endsection
