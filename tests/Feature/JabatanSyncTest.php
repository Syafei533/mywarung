<?php

namespace Tests\Feature;

use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Regresi untuk bug yang ditemukan saat code review:
 * JabatanController::update() sebelumnya mengubah nama_jabatan di tabel
 * `jabatans` tanpa menyuntik ulang string `jabatan` yang didenormalisasi
 * ke setiap baris `karyawans`. Akibatnya Karyawan::rekapPerJabatan()
 * (yang GROUP BY kolom `jabatan`, bukan `jabatan_id`) akan memecah data
 * jabatan yang sama menjadi dua baris berbeda setelah rename.
 *
 * Test ini mengunci perilaku yang benar setelah perbaikan, supaya kalau
 * ada perubahan di masa depan yang tidak sengaja menghapus baris
 * `$jabatan->karyawans()->update(...)`, test ini akan gagal duluan
 * sebelum ketahuan saat presentasi di depan asesor.
 */
class JabatanSyncTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_rename_jabatan_mengupdate_semua_karyawan_terkait(): void
    {
        $jabatan = Jabatan::create([
            'nama_jabatan' => 'Koki',
            'gaji_pokok_default' => 5_000_000,
            'tunjangan_default' => 500_000,
        ]);

        $karyawanSatu = Karyawan::factory()->create([
            'jabatan_id' => $jabatan->id,
            'jabatan' => 'Koki',
        ]);
        $karyawanDua = Karyawan::factory()->create([
            'jabatan_id' => $jabatan->id,
            'jabatan' => 'Koki',
        ]);

        $response = $this->actingAs($this->user)->put(route('jabatan.update', $jabatan), [
            'nama_jabatan' => 'Senior Koki',
            'gaji_pokok_default' => 5_500_000,
            'tunjangan_default' => 500_000,
        ]);

        $response->assertRedirect(route('jabatan.index'));

        // Kedua karyawan harus ikut berubah, bukan cuma baris master jabatan.
        $this->assertDatabaseHas('karyawans', [
            'id' => $karyawanSatu->id,
            'jabatan' => 'Senior Koki',
        ]);
        $this->assertDatabaseHas('karyawans', [
            'id' => $karyawanDua->id,
            'jabatan' => 'Senior Koki',
        ]);

        // Rekap tidak boleh terpecah jadi dua baris untuk jabatan yang sama.
        $rekap = collect(Karyawan::rekapPerJabatan())->pluck('jabatan');
        $this->assertCount(1, $rekap);
        $this->assertEquals('Senior Koki', $rekap->first());
    }

    public function test_tidak_bisa_hapus_jabatan_yang_masih_dipakai_karyawan(): void
    {
        $jabatan = Jabatan::create([
            'nama_jabatan' => 'Barista',
            'gaji_pokok_default' => 4_000_000,
            'tunjangan_default' => 400_000,
        ]);

        Karyawan::factory()->create([
            'jabatan_id' => $jabatan->id,
            'jabatan' => 'Barista',
        ]);

        $response = $this->actingAs($this->user)->delete(route('jabatan.destroy', $jabatan));

        $response->assertRedirect(route('jabatan.index'));
        $this->assertDatabaseHas('jabatans', ['id' => $jabatan->id]);
    }

    public function test_jabatan_tanpa_karyawan_bisa_dihapus(): void
    {
        $jabatan = Jabatan::create([
            'nama_jabatan' => 'Pramusaji',
            'gaji_pokok_default' => 2_500_000,
            'tunjangan_default' => 0,
        ]);

        $response = $this->actingAs($this->user)->delete(route('jabatan.destroy', $jabatan));

        $response->assertRedirect(route('jabatan.index'));
        $this->assertDatabaseMissing('jabatans', ['id' => $jabatan->id]);
    }
}
