<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos_criterios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('edital_id')->constrained('editais')->cascadeOnDelete();
            $table->string('nome', 150);
            // decimal(5, 2): até 999,99 com 2 casas. Nota nunca é float (veja a aula).
            $table->decimal('pontuacao_maxima', 5, 2);
            $table->unsignedTinyInteger('ordem'); // 1º grupo = 1º critério de desempate
            $table->timestamps();

            $table->unique(['edital_id', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupos_criterios');
    }
};
