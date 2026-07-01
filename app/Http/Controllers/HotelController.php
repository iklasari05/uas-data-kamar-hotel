<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class HotelController extends Controller
{
public function index()
{
    $hotels = Hotel::all();
    $totalHotel = Hotel::count();

    return view('hotel.index', compact('hotels', 'totalHotel'));
}

    public function detail($id)
    {
        $hotel = Hotel::findOrFail($id);
        return view('hotel.detail', compact('hotel'));
    }

    public function create()
    {
        return view('hotel.create');
    }

    public function store(Request $request)
    {
         $request->validate([
        'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'tipe_kamar' => 'required',
        'harga_per_malam' => 'required|numeric',
        'fasilitas' => 'required',
        'status' => 'required',
        'kapasitas_orang' => 'required|numeric',
    ]);

    $namaGambar = time().'.'.$request->gambar->extension();

    $request->gambar->move(public_path('images'), $namaGambar);

    Hotel::create([
        'gambar' => $namaGambar,
        'tipe_kamar' => $request->tipe_kamar,
        'harga_per_malam' => $request->harga_per_malam,
        'fasilitas' => $request->fasilitas,
        'status' => $request->status,
        'kapasitas_orang' => $request->kapasitas_orang,
    ]);

    return redirect()->route('hotel.index')
            ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        return view('hotel.edit', compact('hotel'));
    }

    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);

    $request->validate([
        'tipe_kamar' => 'required',
        'harga_per_malam' => 'required|numeric',
        'fasilitas' => 'required',
        'status' => 'required',
        'kapasitas_orang' => 'required|numeric',
    ]);

    if ($request->hasFile('gambar')) {

        $namaGambar = time().'.'.$request->gambar->extension();

        $request->gambar->move(public_path('images'), $namaGambar);

        $hotel->gambar = $namaGambar;
    }

    $hotel->tipe_kamar = $request->tipe_kamar;
    $hotel->harga_per_malam = $request->harga_per_malam;
    $hotel->fasilitas = $request->fasilitas;
    $hotel->status = $request->status;
    $hotel->kapasitas_orang = $request->kapasitas_orang;

    $hotel->save();

    return redirect()->route('hotel.index')
                     ->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
         $hotel = Hotel::findOrFail($id);

    $hotel->delete();

    return redirect()->route('hotel.index')
                     ->with('success','Data berhasil dihapus');

    }
    public function home()
{
    $hotels = Hotel::all();

    return view('home', compact('hotels'));
}
public function exportPdf()
{
    $hotels = Hotel::all();

    $pdf = Pdf::loadView('hotel.pdf', compact('hotels'));

    return $pdf->download('Laporan-Data-Kamar-Hotel.pdf');
}
public function dashboard()
{
    $totalHotel = Hotel::count();
    $tersedia = Hotel::where('status', 'Tersedia')->count();
    $terisi = Hotel::where('status', 'Terisi')->count();

    return view('admin.dashboard', compact(
        'totalHotel',
        'tersedia',
        'terisi'
    ));
}
}