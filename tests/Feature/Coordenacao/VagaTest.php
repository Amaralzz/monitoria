<?php

namespace Tests\Feature\Coordenacao;

use App\Enums\Perfil;
use App\Models\Disciplina;
use App\Models\Edital;
use App\Models\Vaga;

class VagaTest extends EditalTestCase
{
    public function test_adiciona_vaga_ao_rascunho(): void
    {
        $edital = Edital::factory()->create();
        $disciplina = Disciplina::factory()->create();

        $this->actingAs($this->coordenador())
            ->post("/editais/{$edital->id}/vagas", ['disciplina_id' => $disciplina->id, 'quantidade' => '2', 'com_bolsa' => '1'])
            ->assertRedirect("/editais/{$edital->id}#vagas");

        $this->assertDatabaseHas('vagas', [
            'edital_id' => $edital->id, 'disciplina_id' => $disciplina->id, 'quantidade' => 2, 'com_bolsa' => true,
        ]);
    }

    public function test_a_mesma_disciplina_nao_tem_duas_vagas_no_edital(): void
    {
        $vaga = Vaga::factory()->create();

        $this->actingAs($this->coordenador())
            ->post("/editais/{$vaga->edital_id}/vagas", ['disciplina_id' => $vaga->disciplina_id, 'quantidade' => '1'])
            ->assertInvalid(['disciplina_id' => 'Esta disciplina já tem vaga neste edital']);
    }

    public function test_nao_aceita_disciplina_inativa_nem_quantidade_zero(): void
    {
        $edital = Edital::factory()->create();
        $inativa = Disciplina::factory()->inativa()->create();

        $this->actingAs($this->coordenador())
            ->post("/editais/{$edital->id}/vagas", ['disciplina_id' => $inativa->id, 'quantidade' => '0'])
            ->assertInvalid(['disciplina_id' => 'Escolha uma disciplina ativa.', 'quantidade']);
    }

    public function test_edita_e_remove_vaga(): void
    {
        $vaga = Vaga::factory()->create(['quantidade' => 1]);
        $coordenador = $this->coordenador();

        $this->actingAs($coordenador)
            ->put("/vagas/{$vaga->id}", ['disciplina_id' => $vaga->disciplina_id, 'quantidade' => '3'])
            ->assertSessionHasNoErrors();
        $this->assertSame(3, $vaga->fresh()->quantidade);

        $this->actingAs($coordenador)->delete("/vagas/{$vaga->id}");
        $this->assertModelMissing($vaga);
    }

    public function test_edital_publicado_nao_aceita_mudanca_nas_vagas(): void
    {
        $edital = Edital::factory()->publicado()->create();
        $vaga = Vaga::factory()->for($edital)->create();
        $coordenador = $this->coordenador();

        $this->actingAs($coordenador)->get("/editais/{$edital->id}/vagas/create")->assertForbidden();
        $this->actingAs($coordenador)
            ->post("/editais/{$edital->id}/vagas", ['disciplina_id' => Disciplina::factory()->create()->id, 'quantidade' => '1'])
            ->assertForbidden();
        $this->actingAs($coordenador)->delete("/vagas/{$vaga->id}")->assertForbidden();

        $this->assertModelExists($vaga);
    }

    public function test_avaliador_nao_mexe_em_vagas(): void
    {
        $edital = Edital::factory()->create();

        $this->actingAs($this->usuarioCom(Perfil::Avaliador))
            ->post("/editais/{$edital->id}/vagas", ['disciplina_id' => Disciplina::factory()->create()->id, 'quantidade' => '1'])
            ->assertForbidden();
    }

    public function test_disciplina_usada_em_vaga_nao_pode_ser_excluida(): void
    {
        // Lembra da Etapa 2? A chave estrangeira com restrictOnDelete entra em ação aqui.
        $vaga = Vaga::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/disciplinas/{$vaga->disciplina_id}")
            ->assertSessionHas('error', 'Esta disciplina está em uso. Desative-a em vez de excluir.');

        $this->assertModelExists($vaga->disciplina);
    }
}
