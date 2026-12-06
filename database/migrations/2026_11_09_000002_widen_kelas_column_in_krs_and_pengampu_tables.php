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
        Schema::table('krs', function (Blueprint $table) {
            $table->string('kelas', 50)->change();
        });

        if (Schema::hasTable('pengampus') && Schema::hasColumn('pengampus', 'kelas')) {
            Schema::table('pengampus', function (Blueprint $table) {
                $table->string('kelas', 50)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('krs', function (Blueprint $table) {
            $table->string('kelas', 20)->change();
        });

        if (Schema::hasTable('pengampus') && Schema::hasColumn('pengampus', 'kelas')) {
            Schema::table('pengampus', function (Blueprint $table) {
                $table->string('kelas', 20)->change();
            });
        }
    }
};
