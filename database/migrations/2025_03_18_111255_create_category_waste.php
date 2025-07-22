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
        Schema::create('category_waste', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->float('price_per_kg')->default(0);
            $table->enum('type', ['Organik', 'Anorganik', 'B3 (Berbahaya)', 'Elektronik', 'Campuran'])->default('Organik');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_waste');
    }
};
