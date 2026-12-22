<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editais', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->unique(); // ex.: 001/2027
            $table->string('titulo', 200);
            $table->text('descricao')->nullable();
            $table->string('status', 20)->default('rascunho')->index(); // Enum StatusEdital

            // Calendário: uma coluna por marco (decisão do plano: mais simples que uma tabela de etapas).
            $table->dateTime('inscricao_inicio');
            $table->dateTime('inscricao_fim');
            $table->dateTime('avaliacao_inicio');
            $table->dateTime('avaliacao_fim');
            $table->dateTime('resultado_preliminar_em');
            $table->dateTime('recurso_inicio');
            $table->dateTime('recurso_fim');
            $table->dateTime('resultado_final_em');

            $table->dateTime('publicado_em')->nullable();
            $table->foreignId('criado_por')->constrained('users'); // usuários nunca são excluídos
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('editais');
    }
};
