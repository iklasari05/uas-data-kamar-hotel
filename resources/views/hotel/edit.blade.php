@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Edit Data Kamar Hotel</h2>

    <form action="{{ route('hotel.update',$hotel->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Gambar</label><br>

            <img src="{{ asset('images/'.$hotel->gambar) }}" width="150" class="mb-2">

            <input type="file" name="gambar" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tipe Kamar</label>
            <input type="text"
                   name="tipe_kamar"
                   value="{{ $hotel->tipe_kamar }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Harga per Malam</label>
            <input type="number"
                   name="harga_per_malam"
                   value="{{ $hotel->harga_per_malam }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Fasilitas</label>

            <textarea
                name="fasilitas"
                class="form-control"
                rows="4">{{ $hotel->fasilitas }}</textarea>

        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">

                <option value="Tersedia"
                {{ $hotel->status=='Tersedia' ? 'selected' : '' }}>
                    Tersedia
                </option>

                <option value="Terisi"
                {{ $hotel->status=='Terisi' ? 'selected' : '' }}>
                    Terisi
                </option>

            </select>

        </div>

        <div class="mb-3">
            <label>Kapasitas Orang</label>

            <input
                type="number"
                name="kapasitas_orang"
                value="{{ $hotel->kapasitas_orang }}"
                class="form-control">

        </div>

        <button class="btn btn-success">
            Update
        </button>

        <a href="{{ route('hotel.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection