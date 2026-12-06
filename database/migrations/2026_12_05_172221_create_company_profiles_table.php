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
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();

            // Identitas Perusahaan
            $table->string('company_name');
            $table->string('tagline')->nullable();

            // Informasi Perusahaan
            $table->text('description')->nullable();
            $table->longText('history')->nullable();

            // Visi dan Misi
            $table->text('vision')->nullable();
            $table->longText('mission')->nullable();

            // Kontak Perusahaan
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            // Logo Perusahaan
            $table->string('logo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};