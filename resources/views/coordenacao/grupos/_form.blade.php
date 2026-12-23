@csrf

<x-campo nome="nome" rotulo="Nome do grupo" :valor="$grupo->nome" maxlength="150" required autofocus
         placeholder="Ex.: Desempenho acadêmico" />
<div class="row">
    <div class="col-sm-6">
        <x-campo nome="pontuacao_maxima" rotulo="Nota máxima do grupo" required inputmode="decimal"
                 :valor="$grupo->pontuacao_maxima !== null ? \App\Support\Formato::nota($grupo->pontuacao_maxima) : null"
                 ajuda="Aceita vírgula (ex.: 12,5). Os grupos do edital precisam somar 100." />
    </div>
    <div class="col-sm-6">
        <x-campo nome="ordem" rotulo="Ordem" :valor="$grupo->ordem" type="number" min="1" max="50" required
                 ajuda="O grupo de ordem 1 é o primeiro critério de desempate." />
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('editais.show', $edital).'#criterios' }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
