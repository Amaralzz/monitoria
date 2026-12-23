# Changelog

Todas as mudanças relevantes deste projeto são registradas aqui.

O formato segue o [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/) e o projeto
usa [Versionamento Semântico](https://semver.org/lang/pt-BR/).

## [Não lançado]

### Corrigido
- Acentuação corrompida nas mensagens de exclusão de disciplina.

### Adicionado
- Vagas do edital (disciplina, quantidade e bolsa; uma vaga por disciplina em cada edital).
- Grupos de critérios (com ordem, que também define o desempate) e critérios com nota máxima e orientação para a banca; notas aceitam vírgula.
- Publicação do edital com checklist de pendências (vaga, grupos com critérios, soma dos grupos = 100, inscrição ainda não encerrada) e opção de voltar a rascunho.
- Seeder com um edital publicado completo e um rascunho incompleto.
- Editais (Coordenação e Administrador): número, título, descrição e calendário com 8 marcos validados em ordem; status rascunho/publicado; fase atual calculada pelas datas; edição e exclusão só em rascunho (EditalPolicy).
- Campos de data e hora no formato brasileiro (dd/mm/aaaa hh:mm, 24h), com calendário em português (flatpickr) e validação no servidor.
- Cadastro de cursos e disciplinas (só Administrador), com busca, paginação, ativar/desativar e exclusão bloqueada quando há vínculos.
- Cadastro de usuários internos pelo Administrador, com envio de link para o próprio usuário criar a senha e opção de reenviar o link.
- Usuário desativado não consegue entrar e é desconectado no próximo clique; o administrador não pode desativar nem rebaixar a si mesmo.
- Seeder de cursos e disciplinas de exemplo.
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
