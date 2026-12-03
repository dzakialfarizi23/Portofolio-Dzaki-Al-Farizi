<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('title');  // Nama sertifikat / penghargaan
            $table->string('issuer'); // Lembaga penerbit (Dicoding, BNSP, Coursera, dll)
            $table->date('issued_date');
            $table->string('credential_url')->nullable(); // Tautan verifikasi sertifikat
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
