<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Kamar Hotel</title>

    <style>

        body{
            font-family: Arial, Helvetica, sans-serif;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table,th,td{
            border:1px solid black;
        }

        th{
            background:#0d6efd;
            color:white;
            padding:8px;
        }

        td{
            padding:8px;
        }

        h2{
            text-align:center;
        }

    </style>

</head>

<body>

<h2>Laporan Data Kamar Hotel</h2>

<table>

    <thead>

        <tr>

            <th>No</th>

            <th>Tipe Kamar</th>

            <th>Harga</th>

            <th>Status</th>

            <th>Kapasitas</th>

        </tr>

    </thead>

    <tbody>

        @foreach($hotels as $hotel)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $hotel->tipe_kamar }}</td>

            <td>
                Rp {{ number_format($hotel->harga_per_malam,0,',','.') }}
            </td>

            <td>{{ $hotel->status }}</td>

            <td>{{ $hotel->kapasitas_orang }} Orang</td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>