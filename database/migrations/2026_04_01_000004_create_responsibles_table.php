<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration para criação da tabela de Responsáveis.
 *
 * Registra pessoas ou equipes responsáveis por processos
 * (ex: "Equipe de Recrutamento", "Departamento de RH").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responsibles', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // Nome do responsável ou equipe
            $table->string('email')->nullable();        // Email de contato
            $table->string('role')->nullable();         // Cargo/função
            $table->string('department')->nullable();   // Departamento
            $table->string('phone')->nullable();        // Telefone de contato
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responsibles');
    }
};
