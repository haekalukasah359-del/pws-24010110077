<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'SUMUT')->firstOrFail(); // ganti kode provinsi Anda

        $cities = [
            ['code' => '1201', 'name' => 'Kabupaten Tapanuli tengah'],
            ['code' => '1202', 'name' => 'Kabupaten Tapanuli Utara'],
            ['code' => '1203', 'name' => 'Kabupaten Tapanuli Selatan'],
            ['code' => '1204', 'name' => 'Kabupaten Nias'],
        ]; // verifikasi kode, ganti dengan kota provinsi Anda

        foreach ($cities as $c) {
            City::create($c + ['province_id' => $province->id]);
        }
    }
}