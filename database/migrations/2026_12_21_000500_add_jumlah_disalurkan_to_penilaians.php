<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // nominal dicatat saat disalurkan, supaya laporan tidak berubah bila anggaran diubah
        Schema::table('penilaians', fn (Blueprint $table) => $table->unsignedBigInteger('jumlah_disalurkan')->nullable());
        DB::update('update penilaians set jumlah_disalurkan = (select besaran_bantuan from periodes where periodes.id = penilaians.periode_id) where tersalurkan_at is not null');
    }

    public function down(): void
    {
        Schema::table('penilaians', fn (Blueprint $table) => $table->dropColumn('jumlah_disalurkan'));
    }
};
