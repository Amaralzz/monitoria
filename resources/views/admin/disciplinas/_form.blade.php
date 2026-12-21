@csrf

<div class="mb-3">
    <label for="curso_id" class="form-label">Curso <span class="text-danger" aria-hidden="true">*</span></label>
    <select id="curso_id" name="curso_id" required
            @class(['form-select', 'is-invalid' => $errors->has('curso_id')])
            @error('curso_id') aria-describedby="curso_id-erro" @enderror>
        <option value="">Selecione...</option>
        @foreach ($cursos as $curso)
            <option value="{{ $curso->id }}" @selected(old('curso_id', $disciplina->curso_id) == $curso->id)>
                {{ $curso->sigla }} — {{ $curso->nome }}{{ $curso->ativo ? '' : ' (inativo)' }}
            </option>
        @endforeach
    </select>
    @error('curso_id')
        <div id="curso_id-erro" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<x-campo nome="codigo" rotulo="Código" :valor="$disciplina->codigo" maxlength="20" required
         ajuda="Ex.: SI101. Não pode repetir dentro do mesmo curso." />
<x-campo nome="nome" rotulo="Nome da disciplina" :valor="$disciplina->nome" maxlength="150" required />
<x-campo nome="periodo" rotulo="Período" :valor="$disciplina->periodo" type="number" min="1" max="12"
         ajuda="Opcional. Em qual período do curso a disciplina é oferecida (1 a 12)." />
<x-campo-ativo :valor="$disciplina->ativo" />

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('admin.disciplinas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
