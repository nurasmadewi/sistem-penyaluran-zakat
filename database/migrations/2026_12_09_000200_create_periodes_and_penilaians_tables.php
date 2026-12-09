<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamp('dikunci_at')->nullable();
            $table->timestamps();
        });

        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periodes')->cascadeOnDelete();
            $table->foreignId('mustahik_id')->nullable()->constrained('mustahiks')->nullOnDelete();
            // salinan data mustahik saat dihitung (riwayat tidak berubah)
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('golongan')->nullable();
            $table->unsignedInteger('penghasilan');
            $table->unsignedTinyInteger('tanggungan');
            $table->unsignedTinyInteger('skor_tempat_tinggal');
            $table->string('penilaian_pengurus')->nullable();
            // hasil
            $table->json('detail');
            $table->decimal('z', 6, 2);
            $table->string('kategori');
            $table->boolean('ditetapkan')->default(false);
            $table->timestamps();
            $table->unique(['periode_id', 'mustahik_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
        Schema::dropIfExists('periodes');
    }
};
