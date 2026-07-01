@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">Tambah Data Kamar Hotel</h2>
    @if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

    <form action="{{ route('hotel.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tipe Kamar</label>
            <input type="text" name="tipe_kamar" class="form-control">
        </div>

        <div class="mb-3">
            <label>Harga per Malam</label>
            <input type="number" name="harga_per_malam" class="form-control">
        </div>

        <div class="mb-3">
            <label>Fasilitas</label>
            <textarea name="fasilitas" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">
                <option value="">-- Pilih Status --</option>
                <option value="Tersedia">Tersedia</option>
                <option value="Terisi">Terisi</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Kapasitas Orang</label>
            <input type="number" name="kapasitas_orang" class="form-control">
        </div>

        <button class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('hotel.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection