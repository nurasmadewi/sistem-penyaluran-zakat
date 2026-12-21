<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // disimpan di database agar ikut tercadangkan dan tidak bisa diakses lewat URL publik
        Schema::create('berkas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mustahik_id');
            $table->string('jenis', 10);
            $table->string('mime', 50);
            $table->binary('isi');
            $table->timestamps();
            $table->unique(['mustahik_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};
