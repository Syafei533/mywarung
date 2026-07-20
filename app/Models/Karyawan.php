<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Karyawan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip', 'nama', 'jabatan_id', 'jabatan', 'gaji_pokok',
        'tunjangan', 'jam_lembur', 'tarif_lembur_per_jam', 'ikut_bpjs',
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2',
        'tunjangan' => 'decimal:2',
        'tarif_lembur_per_jam' => 'decimal:2',
        'ikut_bpjs' => 'boolean',
    ];

    public function slipGajis(): HasMany
    {
        return $this->hasMany(SlipGaji::class);
    }

    public function jabatanRef(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function scopeGajiDiAtas(Builder $query, float $nominal): Builder
    {
        return $query->whereRaw('(gaji_pokok + tunjangan) > ?', [$nominal]);
    }

    public static function rekapPerJabatan(): array
    {
        return \DB::select('
            SELECT jabatan,
                   COUNT(*) AS jumlah_karyawan,
                   SUM(gaji_pokok) AS total_gaji_pokok,
                   SUM(tunjangan) AS total_tunjangan,
                   SUM(gaji_pokok + tunjangan) AS total_gaji_kotor
            FROM karyawans
            GROUP BY jabatan
            ORDER BY total_gaji_kotor DESC
        ');
    }
}
