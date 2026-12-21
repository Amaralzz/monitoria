{{--
    Campo de formulário com rótulo, valor antigo e mensagem de erro.
    Uso: <x-campo nome="sigla" rotulo="Sigla" :valor="$curso->sigla" maxlength="20" required />
    Os atributos extras (maxlength, required, type...) vão direto para o <input>.
--}}
@props(['nome', 'rotulo', 'valor' => null, 'ajuda' => null])

@php($idAjuda = $ajuda ? "{$nome}-ajuda" : null)

<div class="mb-3">
    <label for="{{ $nome }}" class="form-label">
        {{ $rotulo }}
        @if ($attributes->has('required'))
            <span class="text-danger" aria-hidden="true">*</span>
        @endif
    </label>

    <input id="{{ $nome }}" name="{{ $nome }}" value="{{ old($nome, $valor) }}"
           {{ $attributes->merge(['type' => 'text'])->class(['form-control', 'is-invalid' => $errors->has($nome)]) }}
           @if ($errors->has($nome) || $idAjuda)
               aria-describedby="{{ trim(($errors->has($nome) ? "{$nome}-erro " : '').$idAjuda) }}"
           @endif>

    @if ($ajuda)
        <div id="{{ $idAjuda }}" class="form-text">{{ $ajuda }}</div>
    @endif

    @error($nome)
        <div id="{{ $nome }}-erro" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
