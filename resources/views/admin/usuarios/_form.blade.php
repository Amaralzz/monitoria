@csrf

<x-campo nome="name" rotulo="Nome" :valor="$usuario->name" maxlength="150" required autofocus />
<x-campo nome="email" rotulo="E-mail" :valor="$usuario->email" type="email" maxlength="255" required />

<div class="mb-3">
    <label for="perfil" class="form-label">Perfil <span class="text-danger" aria-hidden="true">*</span></label>
    <select id="perfil" name="perfil" required
            @class(['form-select', 'is-invalid' => $errors->has('perfil')])
            @error('perfil') aria-describedby="perfil-erro" @enderror>
        @if (count($perfis) > 1)
            <option value="">Selecione...</option>
        @endif
        @foreach ($perfis as $perfil)
            <option value="{{ $perfil->value }}" @selected(old('perfil', $usuario->perfil()?->value) === $perfil->value)>
                {{ $perfil->rotulo() }}
            </option>
        @endforeach
    </select>
    @error('perfil')
        <div id="perfil-erro" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<x-campo-ativo :valor="$usuario->ativo" />

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
