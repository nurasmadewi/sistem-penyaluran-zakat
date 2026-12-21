<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('periodes', function (Blueprint $table) {
            $table->unsignedBigInteger('dana_tersedia')->nullable()->after('nama');
            $table->unsignedBigInteger('besaran_bantuan')->nullable()->after('dana_tersedia');
        });

        Schema::table('penilaians', function (Blueprint $table) {
            $table->timestamp('tersalurkan_at')->nullable()->after('ditetapkan');
        });
    }

    public function down(): void
    {
        Schema::table('periodes', function (Blueprint $table) {
            $table->dropColumn(['dana_tersedia', 'besaran_bantuan']);
        });

        Schema::table('penilaians', function (Blueprint $table) {
            $table->dropColumn('tersalurkan_at');
        });
    }
};
