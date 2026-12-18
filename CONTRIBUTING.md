# Como contribuir

## Branches

- `main` é protegida: ninguém faz commit direto nela.
- Todo trabalho acontece em uma branch criada a partir da `main`:

| Prefixo | Quando usar | Exemplo |
|---|---|---|
| `feature/` | Nova funcionalidade | `feature/cadastro-editais` |
| `fix/` | Correção de erro | `fix/prazo-inscricao` |
| `docs/` | Só documentação | `docs/readme-instalacao` |
| `refactor/` | Melhoria interna sem mudar comportamento | `refactor/service-classificacao` |
| `test/` | Só testes | `test/bloqueio-fora-do-prazo` |
| `chore/` | Configuração, dependências, ferramentas | `chore/pipeline-ci` |

## Commits (Conventional Commits)

Formato: `tipo(escopo): descrição no imperativo, em minúsculas`

```
feat(editais): adiciona cadastro de vagas por disciplina
fix(inscricoes): bloqueia inscrição após o fim do prazo
docs(readme): explica instalação no Laragon
test(avaliacoes): cobre avaliador fora da banca
chore(ci): roda testes a cada push
```

Tipos: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`.

## Antes de abrir o Pull Request

1. `vendor/bin/pint` (formatação)
2. `php artisan test` (todos os testes passando)
3. Conferir que nenhum segredo (`.env`, senhas, chaves) entrou no commit

## Modelo de Pull Request

```markdown
## Descrição
O que foi feito.

## Motivação
Por que foi feito (regra de negócio, problema resolvido).

## Como testar
Passo a passo para testar no navegador, com o usuário de teste a usar.

## Impactos
Migrations, novas permissões, variáveis de ambiente, mudanças de comportamento.

## Checklist
- [ ] Testes de feature cobrindo caminho feliz e bloqueios
- [ ] Pint executado
- [ ] Permissões checadas no servidor
- [ ] CHANGELOG atualizado
```

## Padrões de código

- Domínio em português (classes, métodos, variáveis), seguindo PSR-12.
- Controllers enxutos; regras de negócio nos Models ou em Services.
- Validação em Form Requests, com nomes de campos em português.
- Status e perfis em Enums, sem números "mágicos".
- `DB::transaction` em gravações compostas; `try/catch` com `Log::error`.
- Permissões e prazos sempre checados no servidor.
