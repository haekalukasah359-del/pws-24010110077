<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase, WilayahTestHelpers;

    public function test_perubahan_city_tercatat_di_audit_log(): void
    {
        $city = $this->kota();
        $op = $this->akun('operator');
        $log = $this->captureLog('audit');

        $this->actingAs($op, 'api')
            ->patchJson("/api/cities/{$city->id}", ['name' => 'Kab Tapanuli Tengah'])
            ->assertOk();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('city.updated', $lines[0]['message']);
        $this->assertSame($op->id, $lines[0]['context']['user_id']);
        $this->assertSame($city->id, $lines[0]['context']['id']);
        $this->assertSame(
            ['name' => ['old' => 'Kabupaten Tapanuli Tengah', 'new' => 'Kab Tapanuli Tengah']],
            $lines[0]['context']['changes']
        );
    }

    public function test_membuat_district_mencatat_semua_kolom_dengan_old_null(): void
    {
        $city = $this->kota();
        $log = $this->captureLog('audit');

        $this->actingAs($this->akun('admin'), 'api')->postJson('/api/districts', [
            'city_id' => $city->id, 'code' => '120101', 'name' => 'Barus',
        ])->assertCreated();

        $line = $this->logLines($log)[0];
        $this->assertSame('district.created', $line['message']);
        $this->assertSame(['old' => null, 'new' => 'Barus'], $line['context']['changes']['name']);
        $this->assertArrayNotHasKey('id', $line['context']['changes']);
        $this->assertArrayNotHasKey('created_at', $line['context']['changes']);
    }

    public function test_hapus_lalu_restore_menulis_tepat_dua_baris(): void
    {
        $city = $this->kota();
        $admin = $this->akun('admin');
        $log = $this->captureLog('audit');

        $this->actingAs($admin, 'api')->deleteJson("/api/cities/{$city->id}")->assertNoContent();
        $this->actingAs($admin, 'api')->postJson("/api/cities/{$city->id}/restore")->assertOk();

        $messages = array_column($this->logLines($log), 'message');
        $this->assertSame(['city.deleted', 'city.restored'], $messages);
    }

    public function test_request_yang_ditolak_tidak_menulis_audit_log(): void
    {
        $city = $this->kota();
        $log = $this->captureLog('audit');

        $this->actingAs($this->akun('user'), 'api')
            ->patchJson("/api/cities/{$city->id}", ['name' => 'X'])->assertForbidden();
        $this->actingAs($this->akun('admin'), 'api')
            ->deleteJson("/api/provinces/{$city->province_id}")->assertStatus(409);

        $this->assertSame([], $this->logLines($log));
    }
}