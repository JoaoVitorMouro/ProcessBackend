<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration para criação da tabela de Documentação.
 *
 * Registra documentos associados a processos
 * (ex: "Fluxo de recrutamento", "Modelo de avaliação", etc.).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // Nome do documento
            $table->text('description')->nullable();    // Descrição do conteúdo
            $table->string('file_path')->nullable();    // Caminho do arquivo (upload)
            $table->string('url')->nullable();          // URL externa do documento
            $table->string('type')->nullable();         // Tipo (ex: "PDF", "Planilha", "Link")
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
