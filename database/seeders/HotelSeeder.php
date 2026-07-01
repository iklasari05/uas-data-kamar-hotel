<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hotels')->insert([

            [
                'gambar' => 'deluxe.jpg',
                'tipe_kamar' => 'Deluxe Room',
                'harga_per_malam' => 750000,
                'fasilitas' => 'WiFi, AC, TV, Sarapan',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
            ],

            [
                'gambar' => 'suite.jpg',
                'tipe_kamar' => 'Suite Room',
                'harga_per_malam' => 1200000,
                'fasilitas' => 'WiFi, AC, Smart TV, Bathtub',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
            ],

            [
                'gambar' => 'family.jpg',
                'tipe_kamar' => 'Family Room',
                'harga_per_malam' => 1500000,
                'fasilitas' => 'WiFi, AC, TV, 2 Queen Bed',
                'status' => 'Terisi',
                'kapasitas_orang' => 4,
            ]

        ]);
    }
}