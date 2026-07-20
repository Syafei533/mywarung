<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawans', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('nama');
            $table->foreignId('jabatan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('jabatan');
            $table->decimal('gaji_pokok', 12, 2);
            $table->decimal('tunjangan', 12, 2)->default(0);
            $table->unsignedInteger('jam_lembur')->default(0);
            $table->decimal('tarif_lembur_per_jam', 12, 2)->default(0);
            $table->boolean('ikut_bpjs')->default(true);
            $table->timestamps();
            $table->index('jabatan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};
