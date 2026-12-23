@csrf

<p class="text-body-secondary">
    Grupo: <strong>{{ $grupo->nome }}</strong> (máximo de {{ \App\Support\Formato::nota($grupo->pontuacao_maxima) }} pontos)
</p>

<x-campo nome="nome" rotulo="Nome do critério" :valor="$criterio->nome" maxlength="150" required autofocus
         placeholder="Ex.: Nota final na disciplina" />
<x-campo nome="pontuacao_maxima" rotulo="Nota máxima do critério" required inputmode="decimal"
         :valor="$criterio->pontuacao_maxima !== null ? \App\Support\Formato::nota($criterio->pontuacao_maxima) : null"
         ajuda="Aceita vírgula. Os critérios podem somar mais que o grupo: o grupo conta no máximo a nota dele." />

<div class="mb-3">
    <label for="orientacao" class="form-label">Orientação ao avaliador</label>
    <textarea id="orientacao" name="orientacao" rows="3" maxlength="2000"
              @class(['form-control', 'is-invalid' => $errors->has('orientacao')])
              aria-describedby="orientacao-ajuda">{{ old('orientacao', $criterio->orientacao) }}</textarea>
    <div id="orientacao-ajuda" class="form-text">Opcional. Ex.: "Considere a média final na disciplina (0 a 10) multiplicada por 4."</div>
    @error('orientacao')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('editais.show', $grupo->edital).'#criterios' }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
