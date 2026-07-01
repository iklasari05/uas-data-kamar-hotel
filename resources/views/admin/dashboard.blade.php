@extends('layouts.app')

@section('content')
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card text-center shadow">
            <div class="card-body">
                <h5>Total Kamar</h5>
                <h2>{{ $totalHotel }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center shadow">
            <div class="card-body">
                <h5>Kamar Tersedia</h5>
                <h2>{{ $tersedia }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center shadow">
            <div class="card-body">
                <h5>Kamar Terisi</h5>
                <h2>{{ $terisi }}</h2>
            </div>
        </div>
    </div>

</div>
<div class="container mt-4">

    <h2 class="mb-4">Dashboard Admin</h2>

    <div class="alert alert-success">
        Selamat Datang,
        <strong>{{ session('username') }}</strong>
    </div>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4 h-100">
                <h1>🏨</h1>
                <h4>Kelola Data Kamar</h4>
                <p>Tambah, ubah, dan hapus data kamar hotel.</p>

                <a href="{{ route('hotel.index') }}" class="btn btn-primary">
                    Kelola Data
                </a>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4 h-100">
                <h1>📄</h1>
                <h4>Export PDF</h4>
                <p>Cetak laporan data kamar hotel.</p>

                <a href="{{ route('hotel.pdf') }}" class="btn btn-danger">
                    Export PDF
                </a>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4 h-100">
                <h1>🚪</h1>
                <h4>Logout</h4>
                <p>Keluar dari halaman admin.</p>

                <a href="{{ route('logout') }}"
                   class="btn btn-secondary"
                   onclick="return confirm('Yakin ingin logout?')">
                    Logout
                </a>
            </div>
        </div>

    </div>

</div>

@endsection