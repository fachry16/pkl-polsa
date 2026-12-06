<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengampu_id')->constrained('pengampus')->cascadeOnDelete();
            $table->decimal('ambang_nilai', 5, 2)->default(70.00);
            $table->decimal('target_persen', 5, 2)->default(75.00);
            $table->text('narasi_analisis')->nullable();
            $table->text('rencana_perbaikan')->nullable();
            $table->string('status')->default('draft');
            $table->foreignId('signed_dosen_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('signed_dosen_at')->nullable();
            $table->foreignId('signed_kaprodi_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('signed_kaprodi_at')->nullable();
            $table->timestamps();

            $table->unique('pengampu_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_portfolios');
    }
};
