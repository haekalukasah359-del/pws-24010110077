<?php

namespace Tests\Feature;

use App\Models\{City, District, Province, User};

trait WilayahTestHelpers
{
    protected function akun(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    protected function provinsi(): Province
    {
        return Province::create(['code' => '12', 'name' => 'SUMATERA UTARA']);
    }

    protected function kota(?Province $p = null): City
    {
        $p ??= $this->provinsi();

        return City::create(['province_id' => $p->id, 'code' => '1201', 'name' => 'Kabupaten Tapanuli Tengah']);
    }

    protected function kecamatan(?City $c = null): District
    {
        $c ??= $this->kota();

        return District::create(['city_id' => $c->id, 'code' => '120101', 'name' => 'Barus']);
    }
}