<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // hanya himpunan yang diubah Sekretaris; sisanya memakai default proposal
        Schema::create('fuzzy_sets', function (Blueprint $table) {
            $table->id();
            $table->string('variabel', 30);
            $table->string('himpunan', 20);
            $table->json('parameter');
            $table->timestamps();
            $table->unique(['variabel', 'himpunan']);
        });

        Schema::table('mustahiks', function (Blueprint $table) {
            foreach (['terdata', 'ada_ktp', 'ada_kk', 'ada_sktm'] as $kolom) {
                $table->boolean($kolom)->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuzzy_sets');
        Schema::table('mustahiks', fn (Blueprint $table) => $table->dropColumn(['terdata', 'ada_ktp', 'ada_kk', 'ada_sktm']));
    }
};
