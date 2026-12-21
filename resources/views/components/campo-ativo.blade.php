{{-- Interruptor "Ativo". O hidden com 0 garante que, desmarcado, o valor 0 seja enviado. --}}
@props(['valor' => true])

<div class="form-check form-switch mb-3">
    <input type="hidden" name="ativo" value="0">
    <input type="checkbox" role="switch" id="ativo" name="ativo" value="1"
           @class(['form-check-input', 'is-invalid' => $errors->has('ativo')])
           @checked(old('ativo', $valor))>
    <label class="form-check-label" for="ativo">Ativo</label>
    @error('ativo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
