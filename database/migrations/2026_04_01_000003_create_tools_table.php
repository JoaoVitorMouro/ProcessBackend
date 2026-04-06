<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration para criação da tabela de Ferramentas/Sistemas.
 *
 * Registra as ferramentas e sistemas utilizados nos processos
 * (ex: Trello, Notion, Sistema de Folha de Pagamento, etc.).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // Nome da ferramenta (ex: "Trello")
            $table->text('description')->nullable();    // Descrição/finalidade da ferramenta
            $table->string('url')->nullable();          // URL de acesso à ferramenta
            $table->string('icon')->nullable();         // Ícone representativo
            $table->string('category')->nullable();     // Categoria (ex: "Gestão de Projetos")
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};
