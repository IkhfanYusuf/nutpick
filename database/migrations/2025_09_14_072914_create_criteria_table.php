<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama kriteria, contoh: Nutrisi
            $table->text('description')->nullable(); // Deskripsi kriteria
            $table->decimal('default_weight', 8, 6)->nullable(); // Optional, bobot default
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
