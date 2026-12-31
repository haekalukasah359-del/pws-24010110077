<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DistrictSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        
        $data = [
            '1201' => [
                ['120101', 'Barus'],
                ['120102', 'Sarkas'],
            ],
            '1202' => [
                ['120201', 'Tarutung'], 
                ['120202', 'Siatas Barita'],
            ],
            '1203' => [
                ['120301', 'Angkola Barat'],
                ['120302', 'Batang Toru'],
            ],
            '1204' => [
                ['120405', 'Hiliduho'],
                ['120406', 'Gifo'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();
            foreach ($districts as [$code, $name]) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $code,
                    'name' => $name,
                ]);
            }
        }
    }
}