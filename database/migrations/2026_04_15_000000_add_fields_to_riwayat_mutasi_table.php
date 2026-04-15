<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_mutasi', function (Blueprint $table) {
            $table->date('tanggal')->nullable()->after('aksi');
            $table->string('no_referensi')->nullable()->after('tanggal');
            $table->string('sumber')->nullable()->after('no_referensi');
            $table->string('tujuan')->nullable()->after('sumber');
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_mutasi', function (Blueprint $table) {
            $table->dropColumn(['tanggal', 'no_referensi', 'sumber', 'tujuan']);
        });
    }
};