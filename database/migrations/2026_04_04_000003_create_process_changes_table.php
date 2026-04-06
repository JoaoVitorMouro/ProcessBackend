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
        Schema::create('process_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_id')->constrained('processes')->cascadeOnDelete();
            $table->string('action'); // created, updated, deleted
            $table->json('old_values')->nullable(); // valores antigos (para updates/deletes)
            $table->json('new_values')->nullable(); // valores novos
            $table->string('changed_by')->default('system'); // pode ser nome ou ID
            $table->text('description')->nullable(); // descrição da mudança
            $table->timestamps();
            $table->softDeletes();

            $table->index('process_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('process_changes');
    }
};
