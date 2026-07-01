@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>{{ $hotel->tipe_kamar }}</h2>

    <img src="{{ asset('images/'.$hotel->gambar) }}"
         width="350">

    <hr>

    <h4>Harga</h4>

    <p>
        Rp {{ number_format($hotel->harga_per_malam,0,',','.') }}
    </p>

    <h4>Fasilitas</h4>

    <p>
        {{ $hotel->fasilitas }}
    </p>

    <h4>Status</h4>

    <p>
        {{ $hotel->status }}
    </p>

    <h4>Kapasitas</h4>

    <p>
        {{ $hotel->kapasitas_orang }} Orang
    </p>

    <a href="{{ route('hotel.index') }}"
       class="btn btn-primary">

       Kembali

    </a>

</div>

@endsection