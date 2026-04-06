<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration para criação das tabelas pivot (muitos-para-muitos).
 *
 * Relaciona processos com ferramentas, responsáveis e documentos.
 * O campo 'notes' permite adicionar contexto à relação
 * (ex: "Utilizado para gestão de candidatos").
 */
return new class extends Migration
{
    public function up(): void
    {
        // Processo ↔ Ferramenta
        Schema::create('process_tool', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained()->cascadeOnDelete();
            $table->text('notes')->nullable();          // Contexto de uso da ferramenta no processo
            $table->timestamps();

            $table->unique(['process_id', 'tool_id']); // Evita duplicidade
        });

        // Processo ↔ Responsável
        Schema::create('process_responsible', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_id')->constrained()->cascadeOnDelete();
            $table->foreignId('responsible_id')->constrained()->cascadeOnDelete();
            $table->text('notes')->nullable();          // Contexto da responsabilidade
            $table->timestamps();

            $table->unique(['process_id', 'responsible_id']);
        });

        // Processo ↔ Documento
        Schema::create('document_process', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->text('notes')->nullable();          // Contexto do documento no processo
            $table->timestamps();

            $table->unique(['process_id', 'document_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_process');
        Schema::dropIfExists('process_responsible');
        Schema::dropIfExists('process_tool');
    }
};
