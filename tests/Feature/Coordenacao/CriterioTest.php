<?php

namespace Tests\Feature\Coordenacao;

use App\Models\Criterio;
use App\Models\Edital;
use App\Models\GrupoCriterio;

class CriterioTest extends EditalTestCase
{
    public function test_cadastra_grupo_aceitando_virgula(): void
    {
        $edital = Edital::factory()->create();

        $this->actingAs($this->coordenador())
            ->post("/editais/{$edital->id}/grupos", ['nome' => 'Entrevista', 'pontuacao_maxima' => '12,5', 'ordem' => '1'])
            ->assertRedirect("/editais/{$edital->id}#criterios");

        $this->assertDatabaseHas('grupos_criterios', ['edital_id' => $edital->id, 'nome' => 'Entrevista', 'pontuacao_maxima' => 12.5]);
    }

    public function test_nota_do_grupo_precisa_ser_positiva_e_ter_ate_duas_casas(): void
    {
        $edital = Edital::factory()->create();
        $coordenador = $this->coordenador();

        $this->actingAs($coordenador)
            ->post("/editais/{$edital->id}/grupos", ['nome' => 'X', 'pontuacao_maxima' => '0', 'ordem' => '1'])
            ->assertInvalid('pontuacao_maxima');

        $this->actingAs($coordenador)
            ->post("/editais/{$edital->id}/grupos", ['nome' => 'X', 'pontuacao_maxima' => '10,555', 'ordem' => '1'])
            ->assertInvalid(['pontuacao_maxima' => 'no máximo 2 casas decimais']);
    }

    public function test_a_ordem_nao_repete_no_mesmo_edital(): void
    {
        $grupo = GrupoCriterio::factory()->create(['ordem' => 1]);

        $this->actingAs($this->coordenador())
            ->post("/editais/{$grupo->edital_id}/grupos", ['nome' => 'Outro', 'pontuacao_maxima' => '40', 'ordem' => '1'])
            ->assertInvalid(['ordem' => 'Já existe um grupo com esta ordem']);
    }

    public function test_a_tela_de_novo_grupo_sugere_a_proxima_ordem(): void
    {
        $grupo = GrupoCriterio::factory()->create(['ordem' => 1]);

        $this->actingAs($this->coordenador())
            ->get("/editais/{$grupo->edital_id}/grupos/create")
            ->assertOk()
            ->assertSee('name="ordem" value="2"', false);
    }

    public function test_cadastra_criterio_no_grupo(): void
    {
        $grupo = GrupoCriterio::factory()->create(['pontuacao_maxima' => 60]);

        // O critério pode valer mais que o grupo: o teto é aplicado na nota (Etapa 6).
        $this->actingAs($this->coordenador())
            ->post("/grupos/{$grupo->id}/criterios", ['nome' => 'CR', 'pontuacao_maxima' => '70', 'orientacao' => 'CR x 7'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('criterios', ['grupo_criterio_id' => $grupo->id, 'nome' => 'CR', 'orientacao' => 'CR x 7']);
    }

    public function test_remover_o_grupo_remove_os_criterios_dele(): void
    {
        $criterio = Criterio::factory()->create();

        $this->actingAs($this->coordenador())->delete("/grupos/{$criterio->grupo_criterio_id}");

        $this->assertModelMissing($criterio);
    }

    public function test_edital_publicado_nao_aceita_mudanca_nos_criterios(): void
    {
        $edital = Edital::factory()->publicado()->create();
        $grupo = GrupoCriterio::factory()->for($edital)->create();
        $criterio = Criterio::factory()->for($grupo, 'grupo')->create(['nome' => 'Original']);
        $coordenador = $this->coordenador();

        $this->actingAs($coordenador)
            ->put("/criterios/{$criterio->id}", ['nome' => 'Alterado', 'pontuacao_maxima' => '10'])
            ->assertForbidden();
        $this->actingAs($coordenador)
            ->post("/grupos/{$grupo->id}/criterios", ['nome' => 'Novo', 'pontuacao_maxima' => '10'])
            ->assertForbidden();
        $this->actingAs($coordenador)->delete("/grupos/{$grupo->id}")->assertForbidden();

        $this->assertSame('Original', $criterio->fresh()->nome);
    }
}
