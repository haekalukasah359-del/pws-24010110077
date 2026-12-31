<?php

namespace Tests\Feature;

use App\Models\City;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityApiTest extends TestCase
{
    use RefreshDatabase, WilayahTestHelpers;

    public function test_tanpa_token_membalas_401_di_daftar_city(): void
    {
        $this->getJson('/api/cities')->assertUnauthorized();
    }

    public function test_tanpa_token_membalas_401_di_route_berjenjang(): void
    {
        $city = $this->kota();
        $this->getJson("/api/cities/{$city->id}/districts")->assertUnauthorized();
        $this->getJson("/api/provinces/{$city->province_id}/cities")->assertUnauthorized();
    }

    public function test_user_boleh_membaca_tetapi_tidak_boleh_membuat_city(): void
    {
        $p = $this->provinsi();
        $user = $this->akun('user');

        $this->actingAs($user, 'api')->getJson('/api/cities')->assertOk();
        $this->actingAs($user, 'api')->postJson('/api/cities', [
            'province_id' => $p->id, 'code' => '52.99', 'name' => 'Kota Uji',
        ])->assertForbidden();

        $this->assertDatabaseCount('cities', 0);
    }

    public function test_operator_boleh_membuat_dan_menghapus_city(): void
    {
        $p = $this->provinsi();
        $op = $this->akun('operator');

        $id = $this->actingAs($op, 'api')->postJson('/api/cities', [
            'province_id' => $p->id, 'code' => '52.99', 'name' => 'Kota Uji',
        ])->assertCreated()->json('data.id');

        $this->actingAs($op, 'api')->deleteJson("/api/cities/{$id}")->assertNoContent();
    }

    public function test_operator_tidak_boleh_menulis_province(): void
    {
        $this->actingAs($this->akun('operator'), 'api')
            ->postJson('/api/provinces', ['code' => '99', 'name' => 'Uji'])
            ->assertForbidden();
    }

    public function test_data_tidak_valid_membalas_422(): void
    {
        $this->actingAs($this->akun('admin'), 'api')
            ->postJson('/api/cities', [])
            ->assertStatus(422);
    }

    public function test_hapus_province_yang_masih_punya_city_membalas_409(): void
    {
        $city = $this->kota();

        $this->actingAs($this->akun('admin'), 'api')
            ->deleteJson("/api/provinces/{$city->province_id}")
            ->assertStatus(409);
    }

    public function test_hapus_city_yang_masih_punya_district_membalas_409(): void
    {
        $district = $this->kecamatan();

        $this->actingAs($this->akun('admin'), 'api')
            ->deleteJson("/api/cities/{$district->city_id}")
            ->assertStatus(409);
    }
}