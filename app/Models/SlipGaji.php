<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlipGaji extends Model
{
    protected $fillable = [
        'karyawan_id', 'periode', 'gaji_bruto',
        'potongan_bpjs', 'potongan_pph21', 'gaji_bersih',
    ];

    protected $casts = [
        'gaji_bruto' => 'decimal:2',
        'potongan_bpjs' => 'decimal:2',
        'potongan_pph21' => 'decimal:2',
        'gaji_bersih' => 'decimal:2',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}
