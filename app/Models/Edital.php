<?php

namespace App\Models;

use App\Enums\FaseEdital;
use App\Enums\StatusEdital;
use App\Support\Formato;
use Carbon\CarbonInterface;
use Database\Factories\EditalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'numero', 'titulo', 'descricao',
    'inscricao_inicio', 'inscricao_fim', 'avaliacao_inicio', 'avaliacao_fim',
    'resultado_preliminar_em', 'recurso_inicio', 'recurso_fim', 'resultado_final_em',
])]
class Edital extends Model
{
    /** @use HasFactory<EditalFactory> */
    use HasFactory;

    /**
     * O Laravel monta o nome da tabela com o plural em INGLÊS: "Edital" viraria "editals".
     * Por isso dizemos o nome certo.
     */
    protected $table = 'editais';

    /**
     * Os marcos do calendário, NA ORDEM em que acontecem.
     * Usado pela validação das datas e pela tela do calendário.
     */
    public const CALENDARIO = [
        'inscricao_inicio' => 'Início das inscrições',
        'inscricao_fim' => 'Fim das inscrições',
        'avaliacao_inicio' => 'Início da avaliação',
        'avaliacao_fim' => 'Fim da avaliação',
        'resultado_preliminar_em' => 'Resultado preliminar',
        'recurso_inicio' => 'Início dos recursos',
        'recurso_fim' => 'Fim dos recursos',
        'resultado_final_em' => 'Resultado final',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusEdital::class,
            'inscricao_inicio' => 'datetime',
            'inscricao_fim' => 'datetime',
            'avaliacao_inicio' => 'datetime',
            'avaliacao_fim' => 'datetime',
            'resultado_preliminar_em' => 'datetime',
            'recurso_inicio' => 'datetime',
            'recurso_fim' => 'datetime',
            'resultado_final_em' => 'datetime',
            'publicado_em' => 'datetime',
        ];
    }

    /** Quem cadastrou o edital. */
    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'criado_por');
    }

    public function vagas(): HasMany
    {
        return $this->hasMany(Vaga::class);
    }

    /** Em ordem: o 1º grupo é o 1º critério de desempate. */
    public function gruposCriterios(): HasMany
    {
        return $this->hasMany(GrupoCriterio::class)->orderBy('ordem');
    }

    /**
     * Soma das notas máximas dos grupos. Para publicar, precisa dar exatamente 100.
     * A conta é feita em CENTÉSIMOS (60,50 vira 6050), que são inteiros e somam sem erro.
     */
    public function somaDosGrupos(): float
    {
        $centesimos = $this->gruposCriterios->sum(fn (GrupoCriterio $g) => (int) round($g->pontuacao_maxima * 100));

        return $centesimos / 100;
    }

    /**
     * O que impede a publicação (regra 5). Lista vazia = pode publicar.
     *
     * @return list<string>
     */
    public function pendenciasParaPublicar(): array
    {
        $this->loadMissing('vagas', 'gruposCriterios.criterios');
        $pendencias = [];

        if ($this->vagas->isEmpty()) {
            $pendencias[] = 'Cadastre pelo menos uma vaga.';
        }

        if ($this->gruposCriterios->isEmpty()) {
            $pendencias[] = 'Cadastre pelo menos um grupo de critérios.';
        }

        foreach ($this->gruposCriterios as $grupo) {
            if ($grupo->criterios->isEmpty()) {
                $pendencias[] = "O grupo \"{$grupo->nome}\" não tem critérios.";
            }
        }

        if ($this->gruposCriterios->isNotEmpty() && $this->somaDosGrupos() != 100) {
            $pendencias[] = 'As notas máximas dos grupos somam '.Formato::nota($this->somaDosGrupos()).'; precisam somar 100.';
        }

        if ($this->inscricao_fim->isPast()) {
            $pendencias[] = 'O fim das inscrições ('.$this->inscricao_fim->format('d/m/Y H:i').') já passou. Ajuste o calendário.';
        }

        return $pendencias;
    }

    public function publicar(): void
    {
        $this->status = StatusEdital::Publicado;
        $this->publicado_em = now();
        $this->save();
    }

    /** Regra 6: só sem inscrições. A checagem de inscrições entra na Etapa 4. */
    public function voltarParaRascunho(): void
    {
        $this->status = StatusEdital::Rascunho;
        $this->publicado_em = null;
        $this->save();
    }

    public function isRascunho(): bool
    {
        return $this->status === StatusEdital::Rascunho;
    }

    /**
     * A fase do calendário em que o edital está AGORA (ou no momento informado).
     * Lê-se de cima para baixo: a primeira condição verdadeira decide.
     */
    public function fase(?CarbonInterface $agora = null): FaseEdital
    {
        $agora ??= now();

        return match (true) {
            $agora->lt($this->inscricao_inicio) => FaseEdital::InscricoesEmBreve,
            $agora->lte($this->inscricao_fim) => FaseEdital::Inscricoes,
            $agora->lte($this->avaliacao_fim) => FaseEdital::Avaliacao,
            $agora->lt($this->resultado_preliminar_em) => FaseEdital::AguardandoResultado,
            $agora->lt($this->recurso_inicio) => FaseEdital::ResultadoPreliminar,
            $agora->lte($this->recurso_fim) => FaseEdital::Recursos,
            $agora->lt($this->resultado_final_em) => FaseEdital::AnaliseRecursos,
            default => FaseEdital::ResultadoFinal,
        };
    }

    /** Procura no número ou no título. */
    public function scopeBusca(Builder $query, ?string $termo): void
    {
        $termo = trim((string) $termo);

        if ($termo === '') {
            return;
        }

        $query->where(function (Builder $q) use ($termo) {
            $q->where('numero', 'like', "%{$termo}%")
                ->orWhere('titulo', 'like', "%{$termo}%");
        });
    }
}
