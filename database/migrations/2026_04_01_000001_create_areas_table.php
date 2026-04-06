<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration para criação da tabela de Áreas.
 *
 * Cada área representa um departamento ou setor da empresa
 * (ex: Área de Pessoas, Financeiro, TI, etc.).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // Nome da área (ex: "Área de Pessoas")
            $table->text('description')->nullable();   // Descrição detalhada da área
            $table->string('icon')->nullable();        // Ícone representativo (ex: "users", "cog")
            $table->string('color', 7)->nullable();    // Cor hex para identificação visual (ex: "#3B82F6")
            $table->timestamps();
            $table->softDeletes();                     // Soft delete para manter histórico
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
