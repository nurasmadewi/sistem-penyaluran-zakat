<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('sekretaris')->after('email');
        });

        Schema::create('fuzzy_rules', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('penghasilan', 20);
            $table->string('tanggungan', 20);
            $table->string('tempat_tinggal', 20);
            $table->string('kesehatan', 20);
            $table->string('prioritas', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuzzy_rules');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
