<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('armada', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kapasitas')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rute_travel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('armada_id')->nullable()->constrained('armada')->nullOnDelete();
            $table->string('kota_asal');
            $table->string('kota_tujuan');
            $table->unsignedInteger('harga');
            $table->string('jenis_kendaraan')->nullable();
            $table->string('estimasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rute_travel');
        Schema::dropIfExists('armada');
    }
};
