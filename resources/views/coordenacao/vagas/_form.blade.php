@csrf

<div class="mb-3">
    <label for="disciplina_id" class="form-label">Disciplina <span class="text-danger" aria-hidden="true">*</span></label>
    <select id="disciplina_id" name="disciplina_id" required
            @class(['form-select', 'is-invalid' => $errors->has('disciplina_id')])
            @error('disciplina_id') aria-describedby="disciplina_id-erro" @enderror>
        <option value="">Selecione...</option>
        @foreach ($disciplinas as $disciplina)
            <option value="{{ $disciplina->id }}" @selected(old('disciplina_id', $vaga->disciplina_id) == $disciplina->id)>
                {{ $disciplina->curso->sigla }} — {{ $disciplina->codigo }} {{ $disciplina->nome }}{{ $disciplina->ativo ? '' : ' (inativa)' }}
            </option>
        @endforeach
    </select>
    @error('disciplina_id')
        <div id="disciplina_id-erro" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<x-campo nome="quantidade" rotulo="Quantidade de vagas" :valor="$vaga->quantidade" type="number" min="1" max="99" required />

<div class="form-check form-switch mb-3">
    <input type="hidden" name="com_bolsa" value="0">
    <input type="checkbox" role="switch" id="com_bolsa" name="com_bolsa" value="1" class="form-check-input"
           @checked(old('com_bolsa', $vaga->com_bolsa))>
    <label class="form-check-label" for="com_bolsa">Com bolsa (monitoria remunerada)</label>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('editais.show', $edital).'#vagas' }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
