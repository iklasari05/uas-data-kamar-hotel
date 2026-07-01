@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Data Kamar Hotel</h2>

        <a href="{{ route('hotel.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

    <table id="hotelTable" class="table table-bordered table-striped">

        <thead class="table-dark">

        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Tipe Kamar</th>
            <th>Harga / Malam</th>
            <th>Fasilitas</th>
            <th>Status</th>
            <th>Kapasitas</th>
            <th width="180">Aksi</th>
        </tr>

        </thead>

        <tbody>

        @forelse($hotels as $hotel)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                <img src="{{ asset('images/'.$hotel->gambar) }}"
                     width="120">
            </td>

            <td>{{ $hotel->tipe_kamar }}</td>

            <td>
                Rp {{ number_format($hotel->harga_per_malam,0,',','.') }}
            </td>

            <td>{{ $hotel->fasilitas }}</td>

            <td>

                @if($hotel->status=="Tersedia")

                    <span class="badge bg-success">
                        Tersedia
                    </span>

                @else

                    <span class="badge bg-danger">
                        Terisi
                    </span>

                @endif

            </td>

            <td>{{ $hotel->kapasitas_orang }} Orang</td>

            <td>

                <a href="{{ route('hotel.edit',$hotel->id) }}"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('hotel.destroy',$hotel->id) }}"
                    method="POST"
                    style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                        class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="8" class="text-center">

                Belum ada data hotel

            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection
@push('scripts')

<script>

$(document).ready(function () {

    $('#hotelTable').DataTable({

        language: {

            search: "Cari :", 

            lengthMenu: "Tampilkan _MENU_ data",

            zeroRecords: "Data tidak ditemukan",

            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",

            paginate: {

                previous: "Sebelumnya",

                next: "Berikutnya"

            }

        }

    });

});

</script>

@endpush