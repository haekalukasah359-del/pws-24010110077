<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CitySeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        $province = Province::where('code', 'SUMUT')->firstOr(); // ganti kode provinsi Anda

        $cities = [
            ['code' => '1201', 'name' => 'Kabupaten Tapanuli tengah'],
            ['code' => '1202', 'name' => 'Kabupaten Tapanuli Utara'],
            ['code' => '1203', 'name' => 'Kabupaten Tapanuli Selatan'],
            ['code' => '1204', 'name' => 'Kabupaten Nias'],
        ]; 

        foreach ($cities as $c) {
            City::create($c + ['province_id' => $province->id]);
        }
    }
}


