<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestoreTest extends TestCase
{
    use RefreshDatabase, WilayahTestHelpers;

    public function test_admin_memulihkan_city_dan_datanya_aktif_lagi(): void
    {
        $city = $this->kota();
        $city->delete();

        $this->actingAs($this->akun('admin'), 'api')
            ->postJson("/api/cities/{$city->id}/restore")->assertOk();

        $this->assertNull($city->fresh()->deleted_at);
    }

    public function test_operator_tidak_boleh_restore_city(): void
    {
        $city = $this->kota();
        $city->delete();

        $this->actingAs($this->akun('operator'), 'api')
            ->postJson("/api/cities/{$city->id}/restore")->assertForbidden();

        $this->assertSoftDeleted('cities', ['id' => $city->id]);
    }

    public function test_user_tidak_boleh_restore_district(): void
    {
        $d = $this->kecamatan();
        $d->delete();

        $this->actingAs($this->akun('user'), 'api')
            ->postJson("/api/districts/{$d->id}/restore")->assertForbidden();
    }

    public function test_restore_data_yang_masih_aktif_atau_tidak_ada_membalas_404(): void
    {
        $city = $this->kota();
        $admin = $this->akun('admin');

        $this->actingAs($admin, 'api')->postJson("/api/cities/{$city->id}/restore")->assertNotFound();
        $this->actingAs($admin, 'api')->postJson('/api/cities/99999/restore')->assertNotFound();
    }

    public function test_restore_city_saat_province_terhapus_membalas_409(): void
    {
        $city = $this->kota();
        $city->delete();
        $city->province->delete(); // sesuaikan nama relasi, atau Province::find(...)->delete()

        $this->actingAs($this->akun('admin'), 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertStatus(409);

        $this->assertSoftDeleted('cities', ['id' => $city->id]);
    }

    public function test_restore_district_saat_city_terhapus_membalas_409(): void
    {
        $d = $this->kecamatan();
        $d->delete();
        $d->city->delete();

        $this->actingAs($this->akun('admin'), 'api')
            ->postJson("/api/districts/{$d->id}/restore")
            ->assertStatus(409);
    }
}
