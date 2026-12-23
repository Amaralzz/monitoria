<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vagas', function (Blueprint $table) {
            $table->id();
            // cascadeOnDelete: apagar um edital (só rascunho pode) apaga as vagas dele junto.
            $table->foreignId('edital_id')->constrained('editais')->cascadeOnDelete();
            // restrictOnDelete: uma disciplina usada em vaga não pode ser apagada.
            $table->foreignId('disciplina_id')->constrained('disciplinas')->restrictOnDelete();
            $table->unsignedSmallInteger('quantidade');
            $table->boolean('com_bolsa')->default(false);
            $table->timestamps();

            $table->unique(['edital_id', 'disciplina_id']); // regra 10: uma vaga por disciplina
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vagas');
    }
};
