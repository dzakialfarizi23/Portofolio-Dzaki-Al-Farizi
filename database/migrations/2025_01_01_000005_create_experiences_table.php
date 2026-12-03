<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('title');        // Contoh: "Staff Divisi IT", "Mahasiswa"
            $table->string('organization'); // Nama kampus / instansi / organisasi
            $table->enum('type', ['Pendidikan', 'Organisasi', 'Magang', 'Kerja']);
            $table->date('start_date');
            $table->date('end_date')->nullable(); // Null jika saat ini masih aktif
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
