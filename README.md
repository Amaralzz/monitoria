# Seleção de Monitores

Sistema web para gerenciar editais de monitoria: publicação do edital, inscrição de alunos
com documentos, avaliação por uma banca, classificação com critérios de desempate,
recursos e resultado final.

> Projeto de estudo, em desenvolvimento. Todos os dados de teste são fictícios.

## Perfis

| Perfil | O que faz |
|---|---|
| Administrador | Gerencia usuários, cursos e disciplinas |
| Coordenação | Cria e publica editais, define a banca, responde recursos, publica resultados |
| Avaliador | Avalia as inscrições das vagas em que está na banca |
| Candidato | Se inscreve, envia documentos, acompanha o resultado e pede recurso |

## Requisitos

- PHP 8.3 ou superior (usamos o 8.4), com as extensões `pdo_mysql`, `mbstring`, `fileinfo`,
  `openssl`, `zip`, `gd`, `intl` e `pdo_sqlite`
- Composer 2
- MySQL 8
- Node.js 20 ou superior e npm

No ambiente de desenvolvimento usamos o **Laragon** no Windows.

## Instalação

```bash
git clone <url-do-repositorio> monitoria
cd monitoria
composer install
cp .env.example .env        # no PowerShell: copy .env.example .env
php artisan key:generate
```

Crie um banco vazio chamado `monitoria` (utf8mb4) no MySQL e confira as variáveis `DB_*`
do `.env`. Depois:

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

Acesse http://localhost:8000.

### Tenho mais de um PHP instalado

Se o comando `php -v` mostrar uma versão antiga, coloque o PHP correto na frente do PATH
**apenas na janela atual do terminal** (PowerShell):

```powershell
$env:Path = "C:\laragon\bin\php\php-8.4.16-nts-Win32-vs17-x64;" + $env:Path
```

Isso não altera o sistema: ao fechar o terminal, volta ao normal.

## Comandos do dia a dia

| Comando | O que faz |
|---|---|
| `php artisan test` | Roda os testes (usam SQLite em memória, sem tocar no banco real) |
| `vendor/bin/pint` | Padroniza a formatação do código |
| `vendor/bin/pint --test` | Só verifica a formatação, sem alterar |
| `php artisan migrate` | Aplica as alterações pendentes no banco |

## Integração contínua (CI)

A cada push ou Pull Request para a `main`, o GitHub Actions roda
[`.github/workflows/ci.yml`](.github/workflows/ci.yml): instala o PHP 8.4 e as
dependências, verifica a formatação com `pint --test` e roda `php artisan test`.
O resultado aparece como ✅ ou ❌ no commit e no PR. Não junte um PR com o CI vermelho.

## Configurações importantes

- Fuso horário: `America/Sao_Paulo` (em `config/app.php`)
- Idioma: `pt_BR`
- Segredos ficam somente no `.env`, que **não** vai para o git

## Como contribuir

Veja o [CONTRIBUTING.md](CONTRIBUTING.md). O histórico de versões está no
[CHANGELOG.md](CHANGELOG.md).
