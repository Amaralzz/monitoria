<?php

namespace Tests\Feature\Coordenacao;

use App\Enums\Perfil;
use App\Models\Criterio;
use App\Models\Edital;
use App\Models\GrupoCriterio;
use App\Models\User;
use App\Models\Vaga;
use Tests\Feature\Admin\AdminTestCase;

/** Base dos testes de vagas, critérios e publicação. */
abstract class EditalTestCase extends AdminTestCase
{
    protected function coordenador(): User
    {
        return $this->usuarioCom(Perfil::Coordenacao);
    }

    /** Um rascunho pronto para publicar: 1 vaga e 2 grupos (60 + 40) com critérios. */
    protected function editalCompleto(array $atributos = []): Edital
    {
        $edital = Edital::factory()->create($atributos);
        Vaga::factory()->for($edital)->create();

        foreach ([[1, 60], [2, 40]] as [$ordem, $maximo]) {
            $grupo = GrupoCriterio::factory()->for($edital)->create(['ordem' => $ordem, 'pontuacao_maxima' => $maximo]);
            Criterio::factory()->for($grupo, 'grupo')->create(['pontuacao_maxima' => $maximo]);
        }

        return $edital;
    }
}
