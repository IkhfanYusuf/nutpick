<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alternatives', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // nama makanan alternatif
            $table->text('description')->nullable(); // deskripsi makanan
            $table->decimal('nutrition_score', 8, 2)->default(0); // nilai gizi (optional, bisa dipakai AHP)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatives');
    }
};
