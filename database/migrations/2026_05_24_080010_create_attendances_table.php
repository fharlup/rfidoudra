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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
        $table->date('tanggal');
        $table->time('waktu_masuk');
        $table->time('waktu_keluar')->nullable(); // Nullable karena saat pagi, waktu keluar belum ada
        $table->string('status'); // Contoh: 'Tepat Waktu' atau 'Terlambat'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
