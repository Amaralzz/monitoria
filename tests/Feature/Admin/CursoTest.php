<?php

namespace Tests\Feature\Admin;

use App\Enums\Perfil;
use App\Models\Curso;
use App\Models\Disciplina;

class CursoTest extends AdminTestCase
{
    public function test_administrador_ve_a_lista_de_cursos(): void
    {
        Curso::factory()->create(['nome' => 'Sistemas de Informação', 'sigla' => 'SI']);

        $this->actingAs($this->admin())
            ->get('/admin/cursos')
            ->assertOk()
            ->assertSee('Sistemas de Informação');
    }

    public function test_a_busca_filtra_por_nome_ou_sigla(): void
    {
        Curso::factory()->create(['nome' => 'Sistemas de Informação', 'sigla' => 'SI']);
        Curso::factory()->create(['nome' => 'Matemática', 'sigla' => 'MAT']);

        $this->actingAs($this->admin())
            ->get('/admin/cursos?busca=MAT')
            ->assertSee('Matemática')
            ->assertDontSee('Sistemas de Informação');
    }

    public function test_a_lista_mostra_15_por_pagina(): void
    {
        Curso::factory()->count(16)->create();

        $this->actingAs($this->admin())
            ->get('/admin/cursos')
            ->assertViewHas('cursos', fn ($cursos) => $cursos->count() === 15 && $cursos->total() === 16);
    }

    public function test_cadastra_curso_e_poe_a_sigla_em_maiusculas(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/cursos', ['nome' => 'Pedagogia', 'sigla' => ' ped ', 'ativo' => '1'])
            ->assertRedirect('/admin/cursos')
            ->assertSessionHas('success', 'Curso cadastrado com sucesso.');

        $this->assertDatabaseHas('cursos', ['nome' => 'Pedagogia', 'sigla' => 'PED', 'ativo' => true]);
    }

    public function test_nome_e_sigla_sao_obrigatorios(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/cursos', ['nome' => '', 'sigla' => ''])
            ->assertSessionHasErrors(['nome', 'sigla']);

        $this->assertDatabaseCount('cursos', 0);
    }

    public function test_nao_aceita_sigla_repetida(): void
    {
        Curso::factory()->create(['sigla' => 'SI']);

        $this->actingAs($this->admin())
            ->post('/admin/cursos', ['nome' => 'Outro curso', 'sigla' => 'si'])
            ->assertSessionHasErrors('sigla');
    }

    public function test_edita_o_curso_mantendo_a_mesma_sigla(): void
    {
        $curso = Curso::factory()->create(['nome' => 'Nome antigo', 'sigla' => 'SI']);

        // Manter a própria sigla NÃO conta como repetida (o ->ignore() do Request).
        $this->actingAs($this->admin())
            ->put("/admin/cursos/{$curso->id}", ['nome' => 'Nome novo', 'sigla' => 'SI', 'ativo' => '0'])
            ->assertRedirect('/admin/cursos');

        $this->assertDatabaseHas('cursos', ['id' => $curso->id, 'nome' => 'Nome novo', 'ativo' => false]);
    }

    public function test_exclui_curso_sem_disciplinas(): void
    {
        $curso = Curso::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/cursos/{$curso->id}")
            ->assertSessionHas('success');

        $this->assertModelMissing($curso);
    }

    public function test_nao_exclui_curso_com_disciplinas(): void
    {
        $curso = Curso::factory()->create();
        Disciplina::factory()->for($curso)->create();

        $this->actingAs($this->admin())
            ->delete("/admin/cursos/{$curso->id}")
            ->assertSessionHas('error', 'Este curso tem disciplinas. Desative-o em vez de excluir.');

        $this->assertModelExists($curso);
    }

    public function test_coordenacao_nao_acessa_nem_grava(): void
    {
        $coordenador = $this->usuarioCom(Perfil::Coordenacao);

        $this->actingAs($coordenador)->get('/admin/cursos')->assertForbidden();

        // Mesmo enviando o formulário "na mão", o servidor recusa.
        $this->actingAs($coordenador)
            ->post('/admin/cursos', ['nome' => 'Invasão', 'sigla' => 'INV'])
            ->assertForbidden();

        $this->assertDatabaseMissing('cursos', ['sigla' => 'INV']);
    }

    public function test_visitante_vai_para_o_login(): void
    {
        $this->get('/admin/cursos')->assertRedirect('/login');
    }
}
