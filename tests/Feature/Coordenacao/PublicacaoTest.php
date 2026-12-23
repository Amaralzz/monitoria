<?php

namespace Tests\Feature\Coordenacao;

use App\Enums\Perfil;
use App\Enums\StatusEdital;
use App\Models\Criterio;
use App\Models\Edital;
use App\Models\GrupoCriterio;
use App\Models\User;
use App\Models\Vaga;
use Database\Seeders\DatabaseSeeder;

class PublicacaoTest extends EditalTestCase
{
    public function test_edital_vazio_lista_todas_as_pendencias(): void
    {
        $pendencias = Edital::factory()->create()->pendenciasParaPublicar();

        $this->assertContains('Cadastre pelo menos uma vaga.', $pendencias);
        $this->assertContains('Cadastre pelo menos um grupo de critérios.', $pendencias);
    }

    public function test_aponta_grupo_sem_criterios_e_soma_diferente_de_100(): void
    {
        $edital = Edital::factory()->create();
        GrupoCriterio::factory()->for($edital)->create(['nome' => 'Entrevista', 'pontuacao_maxima' => 60, 'ordem' => 1]);

        $pendencias = $edital->pendenciasParaPublicar();

        $this->assertContains('O grupo "Entrevista" não tem critérios.', $pendencias);
        $this->assertContains('As notas máximas dos grupos somam 60; precisam somar 100.', $pendencias);
    }

    public function test_aponta_inscricao_que_ja_terminou(): void
    {
        $edital = $this->editalCompleto();
        $this->travelTo($edital->inscricao_fim->copy()->addMinute());

        $this->assertStringContainsString('já passou', implode(' ', $edital->fresh()->pendenciasParaPublicar()));
    }

    public function test_publica_edital_completo(): void
    {
        $edital = $this->editalCompleto();
        $this->assertSame([], $edital->pendenciasParaPublicar());

        $this->actingAs($this->coordenador())
            ->post("/editais/{$edital->id}/publicar")
            ->assertSessionHas('success');

        $edital->refresh();
        $this->assertSame(StatusEdital::Publicado, $edital->status);
        $this->assertNotNull($edital->publicado_em);
    }

    public function test_nao_publica_com_pendencias(): void
    {
        $edital = Edital::factory()->create();

        $this->actingAs($this->coordenador())
            ->post("/editais/{$edital->id}/publicar")
            ->assertSessionHas('error');

        $this->assertSame(StatusEdital::Rascunho, $edital->fresh()->status);
    }

    public function test_soma_com_decimais_que_da_100_exato_publica(): void
    {
        // 1,1 + 64,1 + 34,8 = 100. Com float puro, o PHP calcula 99,99999999999999!
        $edital = Edital::factory()->create();
        Vaga::factory()->for($edital)->create();

        foreach ([[1, '1.1'], [2, '64.1'], [3, '34.8']] as [$ordem, $maximo]) {
            $grupo = GrupoCriterio::factory()->for($edital)->create(['ordem' => $ordem, 'pontuacao_maxima' => $maximo]);
            Criterio::factory()->for($grupo, 'grupo')->create();
        }

        $this->assertSame([], $edital->pendenciasParaPublicar());
    }

    public function test_nao_publica_duas_vezes(): void
    {
        $edital = Edital::factory()->publicado()->create();

        $this->actingAs($this->coordenador())->post("/editais/{$edital->id}/publicar")->assertForbidden();
    }

    public function test_volta_a_rascunho_e_volta_a_poder_editar(): void
    {
        $edital = $this->editalCompleto();
        $edital->publicar();
        $coordenador = $this->coordenador();

        $this->actingAs($coordenador)->get("/editais/{$edital->id}/edit")->assertForbidden();

        $this->actingAs($coordenador)->post("/editais/{$edital->id}/rascunho")->assertSessionHas('success');

        $this->assertNull($edital->fresh()->publicado_em);
        $this->actingAs($coordenador)->get("/editais/{$edital->id}/edit")->assertOk();
    }

    public function test_avaliador_nao_publica(): void
    {
        $edital = $this->editalCompleto();

        $this->actingAs($this->usuarioCom(Perfil::Avaliador))
            ->post("/editais/{$edital->id}/publicar")
            ->assertForbidden();
    }

    public function test_a_pagina_mostra_pendencias_e_esconde_o_botao_publicar(): void
    {
        $edital = Edital::factory()->create();

        $this->actingAs($this->coordenador())
            ->get("/editais/{$edital->id}")
            ->assertSee('Para publicar, falta:')
            ->assertDontSee('Publicar edital');
    }

    public function test_seed_cria_um_edital_publicado_completo_e_um_rascunho_incompleto(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class); // de novo: não pode duplicar

        $publicado = Edital::where('numero', '001/2027')->firstOrFail();
        $rascunho = Edital::where('numero', '002/2027')->firstOrFail();

        $this->assertSame(2, Edital::count());
        $this->assertSame(StatusEdital::Publicado, $publicado->status);
        $this->assertSame(3, $publicado->vagas()->count());
        $this->assertEquals(100, $publicado->somaDosGrupos());
        $this->assertNotEmpty($rascunho->pendenciasParaPublicar());
        $this->assertSame(4, User::count());
    }
}
