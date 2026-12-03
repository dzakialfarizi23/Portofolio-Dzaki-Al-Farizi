<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pivot many-to-many antara projects dan skills.
     * Harus dijalankan SETELAH tabel induk (projects dan skills), karena itu timestamp-nya lebih besar.
     */
    public function up(): void
    {
        Schema::create('project_skill', function (Blueprint $table) {
            $table->id();
            // Sintaks modern: otomatis membaca tabel induk (projects / skills) dan menambah ON DELETE CASCADE
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // Mencegah duplikasi pasangan relasi yang sama
            $table->unique(['project_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_skill');
    }
};
