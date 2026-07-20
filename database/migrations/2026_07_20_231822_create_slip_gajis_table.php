<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slip_gajis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained()->cascadeOnDelete();
            $table->string('periode');
            $table->decimal('gaji_bruto', 12, 2);
            $table->decimal('potongan_bpjs', 12, 2);
            $table->decimal('potongan_pph21', 12, 2);
            $table->decimal('gaji_bersih', 12, 2);
            $table->timestamps();
            $table->unique(['karyawan_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slip_gajis');
    }
};
