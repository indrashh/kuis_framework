<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('nama');
            $table->enum('kategori', ['popcorn', 'bakery', 'drink']);
            $table->decimal('harga', 10, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->boolean('status_tersedia')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foods');
    }
};
