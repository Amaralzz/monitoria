<?php

namespace Tests\Feature\Coordenacao;

use App\Enums\Perfil;
use App\Enums\StatusEdital;
use App\Models\Edital;
use Tests\Feature\Admin\AdminTestCase;

class EditalTest extends AdminTestCase
{
    /** Dados de um formulário válido, com as datas no formato brasileiro. */
    private function dadosValidos(array $troca = []): array
    {
        return array_merge([
            'numero' => '001/2027',
            'titulo' => 'Seleção de Monitores 2027/1',
            'descricao' => 'Edital de teste.',
            'inscricao_inicio' => '01/03/2027 08:00',
            'inscricao_fim' => '10/03/2027 23:59',
            'avaliacao_inicio' => '12/03/2027 08:00',
            'avaliacao_fim' => '15/03/2027 18:00',
            'resultado_preliminar_em' => '16/03/2027 10:00',
            'recurso_inicio' => '16/03/2027 10:00',
            'recurso_fim' => '18/03/2027 23:59',
            'resultado_final_em' => '22/03/2027 10:00',
        ], $troca);
    }

    private function coordenador()
    {
        return $this->usuarioCom(Perfil::Coordenacao);
    }

    public function test_coordenacao_ve_a_lista(): void
    {
        Edital::factory()->create(['titulo' => 'Seleção 2027/1']);

        $this->actingAs($this->coordenador())
            ->get('/editais')
            ->assertOk()
            ->assertSee('Seleção 2027/1')
            ->assertSee('Rascunho');
    }

    public function test_administrador_tambem_acessa(): void
    {
        $this->actingAs($this->admin())->get('/editais')->assertOk();
    }

    public function test_avaliador_e_candidato_recebem_403(): void
    {
        $this->actingAs($this->usuarioCom(Perfil::Avaliador))->get('/editais')->assertForbidden();
        $this->actingAs($this->usuarioCom(Perfil::Candidato))->get('/editais')->assertForbidden();
    }

    public function test_cadastra_edital_como_rascunho_e_guarda_quem_criou(): void
    {
        $coordenador = $this->coordenador();

        $resposta = $this->actingAs($coordenador)->post('/editais', $this->dadosValidos());

        $edital = Edital::firstOrFail();
        $resposta->assertRedirect("/editais/{$edital->id}");
        $this->assertSame(StatusEdital::Rascunho, $edital->status);
        $this->assertSame($coordenador->id, $edital->criado_por);
        $this->assertSame('2027-03-10 23:59', $edital->inscricao_fim->format('Y-m-d H:i'));
    }

    public function test_nao_da_para_publicar_pelo_formulario(): void
    {
        // Mesmo que alguém injete "status=publicado" no formulário, ele é ignorado:
        // status não está no #[Fillable] nem nas regras do Request.
        $this->actingAs($this->coordenador())
            ->post('/editais', $this->dadosValidos(['status' => 'publicado']));

        $this->assertSame(StatusEdital::Rascunho, Edital::firstOrFail()->status);
    }

    public function test_numero_precisa_do_formato_e_nao_repete(): void
    {
        $coordenador = $this->coordenador();

        $this->actingAs($coordenador)
            ->post('/editais', $this->dadosValidos(['numero' => '1/27']))
            ->assertSessionHasErrors(['numero' => 'Use o formato 001/2027 (três dígitos, barra, ano).']);

        Edital::factory()->create(['numero' => '001/2027']);

        $this->actingAs($coordenador)
            ->post('/editais', $this->dadosValidos())
            ->assertSessionHasErrors(['numero' => 'Já existe um edital com este número.']);
    }

    public function test_recusa_inscricao_que_termina_antes_de_comecar(): void
    {
        $this->actingAs($this->coordenador())
            ->post('/editais', $this->dadosValidos(['inscricao_fim' => '20/02/2027 23:59']))
            ->assertSessionHasErrors('inscricao_fim');
    }

    public function test_recusa_avaliacao_que_comeca_durante_as_inscricoes(): void
    {
        $this->actingAs($this->coordenador())
            ->post('/editais', $this->dadosValidos(['avaliacao_inicio' => '05/03/2027 08:00']))
            ->assertSessionHasErrors('avaliacao_inicio');
    }

    public function test_recusa_resultado_final_antes_do_fim_dos_recursos(): void
    {
        $this->actingAs($this->coordenador())
            ->post('/editais', $this->dadosValidos(['resultado_final_em' => '17/03/2027 10:00']))
            ->assertSessionHasErrors('resultado_final_em');
    }

    public function test_a_mensagem_de_data_cita_os_nomes_em_portugues(): void
    {
        // assertInvalid confere se a mensagem do campo CONTÉM o trecho informado.
        $this->actingAs($this->coordenador())
            ->post('/editais', $this->dadosValidos(['inscricao_fim' => '20/02/2027 23:59']))
            ->assertInvalid(['inscricao_fim' => 'Fim das inscrições'])
            ->assertInvalid(['inscricao_fim' => 'Início das inscrições']);
    }

    public function test_recusa_data_que_nao_existe(): void
    {
        // 31 de fevereiro não existe. Sem date_format, o PHP "empurraria" para 3 de março.
        $this->actingAs($this->coordenador())
            ->post('/editais', $this->dadosValidos(['inscricao_inicio' => '31/02/2027 08:00']))
            ->assertInvalid(['inscricao_inicio' => 'Use o formato dd/mm/aaaa hh:mm']);
    }

    public function test_recusa_formato_americano_e_hora_am_pm(): void
    {
        $coordenador = $this->coordenador();

        $this->actingAs($coordenador)
            ->post('/editais', $this->dadosValidos(['inscricao_inicio' => '2027-03-01 08:00']))
            ->assertInvalid('inscricao_inicio');

        $this->actingAs($coordenador)
            ->post('/editais', $this->dadosValidos(['inscricao_inicio' => '01/03/2027 08:00 AM']))
            ->assertInvalid('inscricao_inicio');
    }

    public function test_o_formulario_de_edicao_mostra_as_datas_no_formato_brasileiro(): void
    {
        $edital = Edital::factory()->create(['inscricao_fim' => '2027-03-10 23:59']);

        $this->actingAs($this->coordenador())
            ->get("/editais/{$edital->id}/edit")
            ->assertOk()
            ->assertSee('value="10/03/2027 23:59"', false);
    }

    public function test_edita_rascunho(): void
    {
        $edital = Edital::factory()->create();

        $this->actingAs($this->coordenador())
            ->put("/editais/{$edital->id}", $this->dadosValidos(['titulo' => 'Título corrigido']))
            ->assertRedirect("/editais/{$edital->id}");

        $this->assertSame('Título corrigido', $edital->fresh()->titulo);
    }

    public function test_edital_publicado_nao_pode_ser_editado(): void
    {
        $edital = Edital::factory()->publicado()->create(['titulo' => 'Original']);
        $coordenador = $this->coordenador();

        // Nem a tela de edição abre...
        $this->actingAs($coordenador)->get("/editais/{$edital->id}/edit")->assertForbidden();

        // ...nem o envio direto do formulário passa.
        $this->actingAs($coordenador)
            ->put("/editais/{$edital->id}", $this->dadosValidos(['titulo' => 'Alterado']))
            ->assertForbidden();

        $this->assertSame('Original', $edital->fresh()->titulo);
    }

    public function test_exclui_rascunho(): void
    {
        $edital = Edital::factory()->create();

        $this->actingAs($this->coordenador())
            ->delete("/editais/{$edital->id}")
            ->assertRedirect('/editais');

        $this->assertModelMissing($edital);
    }

    public function test_edital_publicado_nao_pode_ser_excluido(): void
    {
        $edital = Edital::factory()->publicado()->create();

        $this->actingAs($this->coordenador())
            ->delete("/editais/{$edital->id}")
            ->assertForbidden();

        $this->assertModelExists($edital);
    }

    public function test_a_pagina_do_edital_esconde_editar_e_excluir_quando_publicado(): void
    {
        $edital = Edital::factory()->publicado()->create();

        $this->actingAs($this->coordenador())
            ->get("/editais/{$edital->id}")
            ->assertOk()
            ->assertSee('Inscrições em breve') // publicado mostra a fase
            ->assertDontSee("/editais/{$edital->id}/edit");
    }

    public function test_filtra_por_status_e_busca(): void
    {
        Edital::factory()->create(['numero' => '001/2027', 'titulo' => 'Primeiro']);
        Edital::factory()->publicado()->create(['numero' => '002/2027', 'titulo' => 'Segundo']);
        $coordenador = $this->coordenador();

        $this->actingAs($coordenador)->get('/editais?status=publicado')
            ->assertSee('Segundo')->assertDontSee('Primeiro');

        $this->actingAs($coordenador)->get('/editais?busca=001')
            ->assertSee('Primeiro')->assertDontSee('Segundo');
    }

    public function test_menu_mostra_editais_so_para_quem_pode(): void
    {
        $this->actingAs($this->coordenador())->get('/inicio')->assertSee('/editais');
        $this->actingAs($this->usuarioCom(Perfil::Avaliador))->get('/inicio')->assertDontSee('/editais');
    }
}
