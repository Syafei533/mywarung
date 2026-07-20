<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\SlipGaji;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Unit kompetensi: J.620100.034.02 (Melaksanakan pengujian integrasi program)
 *
 * Bedanya dengan unit test di atas: di sini kita menguji alur penuh
 * HTTP request -> routing -> controller -> service -> Eloquent -> DB,
 * memastikan seluruh layer terhubung dengan benar, bukan cuma logikanya.
 */
class PayrollIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_endpoint_proses_gaji_menyimpan_slip_ke_database(): void
    {
        $karyawan = Karyawan::factory()->create([
            'gaji_pokok' => 5_500_000,
            'tunjangan' => 0,
            'ikut_bpjs' => true,
        ]);

        $response = $this->actingAs($this->user)->postJson("/payroll-api/karyawan/{$karyawan->id}/proses", [
            'periode' => '2026-07',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('slip_gajis', [
            'karyawan_id' => $karyawan->id,
            'periode' => '2026-07',
        ]);
    }

    public function test_proses_batch_menghasilkan_slip_untuk_semua_karyawan(): void
    {
        Karyawan::factory()->count(5)->create();

        $response = $this->actingAs($this->user)->postJson('/payroll-api/karyawan/proses-batch', [
            'periode' => '2026-07',
        ]);

        $response->assertStatus(200);
        $this->assertEquals(5, SlipGaji::where('periode', '2026-07')->count());
    }

    public function test_endpoint_menolak_format_periode_yang_salah(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $karyawan = Karyawan::factory()->create();

        $response = $this->actingAs($user)->postJson("/payroll-api/karyawan/{$karyawan->id}/proses", [
            'periode' => '07-2026', // format salah, seharusnya Y-m
        ]);

        $response->assertStatus(422);
    }
}
