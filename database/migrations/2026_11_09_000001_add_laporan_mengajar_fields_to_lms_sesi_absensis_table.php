<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('lms_sesi_absensis', function (Blueprint $table) {
            if (! Schema::hasColumn('lms_sesi_absensis', 'waktu_kuliah')) {
                $table->string('waktu_kuliah', 60)->nullable()->after('tanggal_aktual');
            }
            if (! Schema::hasColumn('lms_sesi_absensis', 'ikhtisar_materi')) {
                $table->text('ikhtisar_materi')->nullable()->after('waktu_kuliah');
            }
            if (! Schema::hasColumn('lms_sesi_absensis', 'is_verified')) {
                $table->boolean('is_verified')->default(true)->after('ikhtisar_materi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lms_sesi_absensis', function (Blueprint $table) {
            $table->dropColumn(['waktu_kuliah', 'ikhtisar_materi', 'is_verified']);
        });
    }
};
