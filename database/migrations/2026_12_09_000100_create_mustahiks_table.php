<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mustahiks', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('golongan'); // fakir | miskin
            $table->unsignedInteger('penghasilan')->default(0); // Rupiah per bulan, integer
            $table->unsignedTinyInteger('tanggungan')->default(0);
            $table->unsignedTinyInteger('skor_tempat_tinggal')->default(0); // 0-100
            $table->string('penilaian_pengurus')->nullable(); // rendah | sedang | tinggi
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mustahiks');
    }
};
