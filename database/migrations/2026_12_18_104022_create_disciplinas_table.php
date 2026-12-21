<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disciplinas', function (Blueprint $table) {
            $table->id();
            // restrictOnDelete: o banco RECUSA apagar um curso que ainda tem disciplinas.
            $table->foreignId('curso_id')->constrained('cursos')->restrictOnDelete();
            $table->string('codigo', 20);
            $table->string('nome', 150)->index();
            $table->unsignedTinyInteger('periodo')->nullable();
            $table->boolean('ativo')->default(true)->index();
            $table->timestamps();

            // O mesmo código pode existir em cursos diferentes, mas não duas vezes no mesmo curso.
            $table->unique(['curso_id', 'codigo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disciplinas');
    }
};
