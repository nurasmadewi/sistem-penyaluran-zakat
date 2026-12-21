<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Periode lama dibiarkan kosong: jenisnya diisi Bendahara, tidak ditebak.
        Schema::table('periodes', fn (Blueprint $t) => $t->string('jenis')->nullable());
    }

    public function down(): void
    {
        Schema::table('periodes', fn (Blueprint $t) => $t->dropColumn('jenis'));
    }
};
