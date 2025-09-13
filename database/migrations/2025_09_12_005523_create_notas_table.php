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
        Schema::create('notas', function (Blueprint $table) {
    $table->id();
    $table->string('titulo');
    $table->text('contenido');
    $table->boolean('publica')->default(true); // para diferenciar públicas/privadas
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // autor
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
