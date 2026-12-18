# Changelog

Todas as mudanças relevantes deste projeto são registradas aqui.

O formato segue o [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/) e o projeto
usa [Versionamento Semântico](https://semver.org/lang/pt-BR/).

## [Não lançado]

### Adicionado
- Login, logout e redefinição de senha com Laravel Fortify, limite de 5 senhas erradas por minuto e regra de senha (mínimo 8, letras e números).
- Perfis Administrador, Coordenação, Avaliador e Candidato (spatie/laravel-permission + Enum `Perfil`), com middleware `role`.
- Layout AdminLTE 4 (Bootstrap 5), página Início e páginas de erro 403, 404, 419 e 500 em português.
- Seeders de perfis e de usuários de teste (fora de produção) e traduções pt_BR (laravel-lang).
- CI passa a compilar o CSS e o JS com o Vite.
- Projeto Laravel 13 criado e configurado para MySQL, fuso `America/Sao_Paulo` e idioma `pt_BR`.
- Laravel Pint configurado (`pint.json`, preset `laravel`).
- Documentação inicial: README, CONTRIBUTING e CHANGELOG.
- Pipeline de CI no GitHub Actions: Pint e testes a cada push e Pull Request.

### Removido
- Tailwind CSS e a página de boas-vindas padrão do Laravel.
