<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration para criação da tabela de Processos.
 *
 * Processos são auto-referenciáveis, ou seja, um processo pode conter
 * subprocessos infinitamente (árvore hierárquica).
 * O campo parent_id aponta para o processo pai, sendo null para processos raiz.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')
                  ->constrained()
                  ->cascadeOnDelete();                  // Área à qual o processo pertence
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('processes')
                  ->cascadeOnDelete();                  // Processo pai (null = processo raiz)
            $table->string('name');                     // Nome do processo
            $table->text('description')->nullable();    // Descrição detalhada
            $table->string('icon')->nullable();         // Ícone visual (ex: "manual", "system")
            $table->string('color', 7)->nullable();     // Cor hex para destaque visual
            $table->enum('type', ['manual', 'systemic', 'hybrid'])->default('manual');
                                                        // Tipo: manual, sistêmico ou híbrido
            $table->enum('status', ['active', 'inactive', 'draft', 'deprecated'])->default('active');
                                                        // Status do processo
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
                                                        // Prioridade/importância
            $table->integer('order')->default(0);       // Ordem de exibição entre irmãos
            $table->timestamps();
            $table->softDeletes();

            $table->index(['area_id', 'parent_id']);    // Índice composto para consultas hierárquicas
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processes');
    }
};
