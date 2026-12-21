<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // rekening atau alamat yang disahkan; perubahan data mustahik sesudahnya tidak menggantinya
        Schema::table('penilaians', fn (Blueprint $table) => $table->text('tujuan_salur')->nullable());
    }

    public function down(): void
    {
        Schema::table('penilaians', fn (Blueprint $table) => $table->dropColumn('tujuan_salur'));
    }
};
