<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProvinceSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        Province::firstOrCreate(['code' => 'NTB'], ['name' => 'Nusa Tenggara Barat']);
        Province::firstOrCreate(['code' => 'NTT'], ['name' => 'Nusa Tenggara Timur']);
        Province::firstOrCreate(['code' => 'SUMUT'], ['name' => 'SUMATERA UTARA']);
    }
}
