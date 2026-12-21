<?php

namespace Tests\Feature\Admin;

use App\Enums\Perfil;
use App\Models\Curso;
use App\Models\Disciplina;
use Illuminate\Support\Facades\DB;

class DisciplinaTest extends AdminTestCase
{
    public function test_lista_disciplinas_com_o_curso_de_cada_uma(): void
    {
        $curso = Curso::factory()->create(['sigla' => 'SI']);
        Disciplina::factory()->for($curso)->create(['nome' => 'Banco de Dados']);

        $this->actingAs($this->admin())
            ->get('/admin/disciplinas')
            ->assertOk()
            ->assertSee('Banco de Dados')
            ->assertSee('SI');
    }

    public function test_a_lista_nao_tem_o_problema_n_mais_1(): void
    {
        Disciplina::factory()->count(15)->create(); // 15 disciplinas, cada uma com seu curso
        $admin = $this->admin();

        // Conta quantas consultas buscam cursos pelo id durante a página.
        $consultasDeCurso = 0;
        DB::listen(function ($consulta) use (&$consultasDeCurso) {
            if (preg_match('/from "cursos" where "cursos"\."id" (=|in)/', $consulta->sql)) {
                $consultasDeCurso++;
            }
        });

        $this->actingAs($admin)->get('/admin/disciplinas')->assertOk();

        // Com with('curso'): 1 consulta para os 15 cursos. Sem ele: seriam 15.
        $this->assertSame(1, $consultasDeCurso);
    }

    public function test_filtra_por_curso(): void
    {
        $si = Curso::factory()->create();
        $mat = Curso::factory()->create();
        Disciplina::factory()->for($si)->create(['nome' => 'Banco de Dados']);
        Disciplina::factory()->for($mat)->create(['nome' => 'Cálculo I']);

        $this->actingAs($this->admin())
            ->get("/admin/disciplinas?curso_id={$mat->id}")
            ->assertSee('Cálculo I')
            ->assertDontSee('Banco de Dados');
    }

    public function test_cadastra_disciplina(): void
    {
        $curso = Curso::factory()->create();

        $this->actingAs($this->admin())
            ->post('/admin/disciplinas', [
                'curso_id' => $curso->id, 'codigo' => 'si101', 'nome' => 'Algoritmos', 'periodo' => '1', 'ativo' => '1',
            ])
            ->assertRedirect('/admin/disciplinas');

        $this->assertDatabaseHas('disciplinas', ['curso_id' => $curso->id, 'codigo' => 'SI101', 'periodo' => 1]);
    }

    public function test_periodo_e_opcional_mas_vai_de_1_a_12(): void
    {
        $curso = Curso::factory()->create();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/disciplinas', ['curso_id' => $curso->id, 'codigo' => 'A1', 'nome' => 'Sem período', 'periodo' => ''])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post('/admin/disciplinas', ['curso_id' => $curso->id, 'codigo' => 'A2', 'nome' => 'Período 13', 'periodo' => '13'])
            ->assertSessionHasErrors('periodo');
    }

    public function test_codigo_repetido_so_e_proibido_no_mesmo_curso(): void
    {
        $si = Curso::factory()->create();
        $mat = Curso::factory()->create();
        Disciplina::factory()->for($si)->create(['codigo' => 'X101']);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/disciplinas', ['curso_id' => $si->id, 'codigo' => 'X101', 'nome' => 'Repetida'])
            ->assertSessionHasErrors(['codigo' => 'Já existe uma disciplina com este código neste curso.']);

        $this->actingAs($admin)
            ->post('/admin/disciplinas', ['curso_id' => $mat->id, 'codigo' => 'X101', 'nome' => 'Em outro curso'])
            ->assertSessionHasNoErrors();
    }

    public function test_nao_cadastra_em_curso_inativo(): void
    {
        $inativo = Curso::factory()->inativo()->create();

        $this->actingAs($this->admin())
            ->post('/admin/disciplinas', ['curso_id' => $inativo->id, 'codigo' => 'Z1', 'nome' => 'Teste'])
            ->assertSessionHasErrors(['curso_id' => 'Escolha um curso ativo.']);
    }

    public function test_edita_disciplina_cujo_curso_foi_desativado(): void
    {
        $curso = Curso::factory()->create();
        $disciplina = Disciplina::factory()->for($curso)->create(['codigo' => 'Z1']);
        $curso->update(['ativo' => false]);

        // A disciplina pode continuar no curso que já tinha, mesmo inativo.
        $this->actingAs($this->admin())
            ->put("/admin/disciplinas/{$disciplina->id}", [
                'curso_id' => $curso->id, 'codigo' => 'Z1', 'nome' => 'Nome corrigido', 'ativo' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('Nome corrigido', $disciplina->fresh()->nome);
    }

    public function test_exclui_disciplina(): void
    {
        $disciplina = Disciplina::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/disciplinas/{$disciplina->id}")
            ->assertSessionHas('success');

        $this->assertModelMissing($disciplina);
    }

    public function test_avaliador_recebe_403(): void
    {
        $this->actingAs($this->usuarioCom(Perfil::Avaliador))
            ->get('/admin/disciplinas')
            ->assertForbidden();
    }
}
