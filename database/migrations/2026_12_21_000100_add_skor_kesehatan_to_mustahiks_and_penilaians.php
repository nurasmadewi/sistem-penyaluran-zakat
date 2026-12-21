<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mustahiks', function (Blueprint $table) {
            $table->unsignedTinyInteger('skor_kesehatan')->default(0)->after('skor_tempat_tinggal');
        });

        Schema::table('penilaians', function (Blueprint $table) {
            $table->unsignedTinyInteger('skor_kesehatan')->default(0)->after('skor_tempat_tinggal');
        });
    }

    public function down(): void
    {
        Schema::table('mustahiks', function (Blueprint $table) {
            $table->dropColumn('skor_kesehatan');
        });

        Schema::table('penilaians', function (Blueprint $table) {
            $table->dropColumn('skor_kesehatan');
        });
    }
};
