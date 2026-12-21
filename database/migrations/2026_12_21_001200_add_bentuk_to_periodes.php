<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // kosong = periode lama: fitrah dianggap beras, maal dianggap uang
        Schema::table('periodes', fn (Blueprint $t) => $t->string('bentuk', 10)->nullable());
    }

    public function down(): void
    {
        Schema::table('periodes', fn (Blueprint $t) => $t->dropColumn('bentuk'));
    }
};
