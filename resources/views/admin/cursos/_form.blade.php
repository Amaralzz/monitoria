{{-- Campos compartilhados entre "novo" e "editar". --}}
@csrf

<x-campo nome="nome" rotulo="Nome do curso" :valor="$curso->nome" maxlength="150" required autofocus />
<x-campo nome="sigla" rotulo="Sigla" :valor="$curso->sigla" maxlength="20" required
         ajuda="Ex.: SI. Será gravada em letras maiúsculas." />
<x-campo-ativo :valor="$curso->ativo" />

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="{{ route('admin.cursos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
