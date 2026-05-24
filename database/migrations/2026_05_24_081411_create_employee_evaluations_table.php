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
        Schema::create('employee_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
        $table->foreignId('evaluation_category_id')->constrained()->onDelete('cascade');
        $table->integer('skor')->comment('Skala 1-5');
        $table->text('keterangan')->nullable();
        $table->string('periode')->comment('Format: YYYY-MM (contoh: 2026-05)'); // Untuk filter bulan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_evaluations');
    }
};
