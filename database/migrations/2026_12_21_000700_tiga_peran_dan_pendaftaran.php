<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mustahiks', function (Blueprint $table) {
            foreach (['kode', 'hp', 'nama_bank', 'no_rekening', 'atas_nama'] as $kolom) {
                $table->string($kolom)->nullable();
            }
            $table->unique('kode');
        });
        foreach (DB::table('mustahiks')->pluck('id') as $id) {
            DB::table('mustahiks')->where('id', $id)->update(['kode' => Str::upper(Str::random(8))]);
        }
        // peran Bidang Sosial dan Ketua digabung ke Sekretaris
        DB::table('users')->whereIn('role', ['bidang_sosial', 'ketua'])->update(['role' => 'sekretaris']);
    }

    public function down(): void
    {
        Schema::table('mustahiks', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->dropColumn(['kode', 'hp', 'nama_bank', 'no_rekening', 'atas_nama']);
        });
    }
};
