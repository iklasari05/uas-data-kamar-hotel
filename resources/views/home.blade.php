@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <!-- Hero -->

    <div class="p-5 mb-5 text-center bg-primary text-white rounded shadow">

        <h1 class="display-4 fw-bold">
            🏨 Hotel Booking
        </h1>

        <p class="lead">
            Temukan kamar hotel terbaik dengan harga terjangkau,
            fasilitas lengkap dan pelayanan terbaik.
        </p>

        <a href="{{ route('hotel.index') }}"
            class="btn btn-warning btn-lg">

            Lihat Data Kamar

        </a>

    </div>

    <!-- Fasilitas -->

    <div class="row text-center mb-5">

        <div class="col-md-3">

            <div class="card p-4 shadow h-100">

                <h2>📶</h2>

                <h5>Free WiFi</h5>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card p-4 shadow h-100">

                <h2>🏊</h2>

                <h5>Kolam Renang</h5>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card p-4 shadow h-100">

                <h2>🚗</h2>

                <h5>Parkir Luas</h5>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card p-4 shadow h-100">

                <h2>🛎</h2>

                <h5>Resepsionis 24 Jam</h5>

            </div>

        </div>

    </div>

    <!-- Kamar -->
     <img src="{{ asset('images/banner.jpg') }}"
     class="img-fluid rounded mb-4"
     alt="Banner Hotel">

    <h2 class="mb-4 text-center">

        Tipe Kamar Hotel

    </h2>

    <div class="row">

        @foreach($hotels as $hotel)

        <div class="col-md-4 mb-4">

            <div class="card h-100 shadow">

                <img
                    src="{{ asset('images/'.$hotel->gambar) }}"
                    class="card-img-top"
                    style="height:230px;object-fit:cover;">

                <div class="card-body">

                    <h4>

                        {{ $hotel->tipe_kamar }}

                    </h4>

                    <p>

                        {{ $hotel->fasilitas }}

                    </p>

                    <h5 class="text-primary">

                        Rp {{ number_format($hotel->harga_per_malam,0,',','.') }}

                    </h5>

                    <span class="badge bg-success">

                        {{ $hotel->status }}

                    </span>

                </div>

                <div class="card-footer text-center">

                    <a href="{{ route('hotel.detail',$hotel->id) }}"
                        class="btn btn-primary">

                        Lihat Detail

                    </a>

                </div>

            </div>

        </div>

        @endforeach

            </div> <!-- Penutup row kamar -->

    <!-- Mengapa Memilih Hotel Kami -->

    <div class="mt-5 text-center">

        <h2 class="mb-4">Mengapa Memilih Hotel Kami?</h2>

        <div class="row mt-4">

            <div class="col-md-3">

                <div class="card p-3 shadow h-100">

                    <h1>⭐</h1>

                    <h5>Pelayanan Terbaik</h5>

                    <p>Staf profesional dan ramah melayani Anda 24 jam.</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card p-3 shadow h-100">

                    <h1>📶</h1>

                    <h5>WiFi Gratis</h5>

                    <p>Nikmati internet cepat di seluruh area hotel.</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card p-3 shadow h-100">

                    <h1>🏊</h1>

                    <h5>Kolam Renang</h5>

                    <p>Kolam renang yang bersih dan nyaman untuk keluarga.</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card p-3 shadow h-100">

                    <h1>🛎️</h1>

                    <h5>Resepsionis 24 Jam</h5>

                    <p>Siap membantu kebutuhan Anda kapan saja.</p>

                </div>

            </div>

        </div>

    </div>

</div>

    </div>

</div>

@endsection