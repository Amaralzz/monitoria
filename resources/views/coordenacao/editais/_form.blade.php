@csrf

<div class="row">
    <div class="col-md-4">
        <x-campo nome="numero" rotulo="Número" :valor="$edital->numero" maxlength="20" required autofocus
                 placeholder="001/2027" ajuda="Formato: três dígitos, barra, ano." />
    </div>
    <div class="col-md-8">
        <x-campo nome="titulo" rotulo="Título" :valor="$edital->titulo" maxlength="200" required
                 placeholder="Seleção de Monitores 2027/1" />
    </div>
</div>

<div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <textarea id="descricao" name="descricao" rows="4" maxlength="5000"
              @class(['form-control', 'is-invalid' => $errors->has('descricao')])
              @error('descricao') aria-describedby="descricao-erro" @enderror>{{ old('descricao', $edital->descricao) }}</textarea>
    @error('descricao')
        <div id="descricao-erro" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<fieldset class="mb-3">
    <legend class="h6">Calendário</legend>
    <p class="text-body-secondary small">Formato: dd/mm/aaaa hh:mm, com hora de 0 a 23 (ex.: 01/03/2027 08:00). As datas precisam estar em ordem: cada fase começa depois (ou no mesmo momento) que a anterior termina.</p>

    <div class="row">
        {{-- Edital::CALENDARIO lista os marcos na ordem certa; a tela só percorre a lista. --}}
        @foreach (\App\Models\Edital::CALENDARIO as $campo => $rotulo)
            <div class="col-md-6">
                {{-- Texto no formato brasileiro; o data-data-hora liga o calendário (app.js). --}}
                <x-campo :nome="$campo" :rotulo="$rotulo" required data-data-hora
                         placeholder="dd/mm/aaaa hh:mm" maxlength="16" autocomplete="off"
                         :valor="$edital->{$campo}?->format('d/m/Y H:i')" />
            </div>
        @endforeach
    </div>
</fieldset>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ $edital->exists ? route('editais.show', $edital) : route('editais.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
