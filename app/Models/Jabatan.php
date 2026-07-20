<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory;

    protected $fillable = ['nama_jabatan', 'gaji_pokok_default', 'tunjangan_default'];

    protected $casts = [
        'gaji_pokok_default' => 'decimal:2',
        'tunjangan_default' => 'decimal:2',
    ];

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class);
    }
}
