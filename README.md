# Sistema Atlas

CRM para acompanhar clientes, oportunidades comerciais e atividades de atendimento. O painel mostra o valor das oportunidades, o andamento das negociações e as tarefas pendentes.

O projeto usa PHP, MySQL e JavaScript. Clientes podem ter várias oportunidades; cada oportunidade reúne suas atividades.

## Rodar localmente

Requer PHP 8 ou superior, PDO MySQL, mbstring e MySQL/MariaDB.

Configure as variáveis de banco e de administração seguindo [.env.example](.env.example). Elas precisam estar no ambiente do processo PHP; não há carregamento automático de `.env`.

Importe `sistema-atlas/database/schema.sql` em um banco local novo. **Esse script recria as tabelas e apaga os dados existentes.** Os registros incluídos são exemplos fictícios.

```bash
php -S localhost:8000 -t sistema-atlas
```

Abra `http://localhost:8000/`. Para autenticar, acesse `/api/index.php?entidade=dashboard` e volte ao painel.

## Acesso à API

Configure `ADMIN_USER` e `ADMIN_PASSWORD_HASH` no servidor. Gere o hash com `password_hash` para uma senha própria. A API exige autenticação; fora do ambiente local, também exige HTTPS.

As entidades são `clientes`, `oportunidades`, `atividades` e `dashboard`. As três primeiras aceitam GET, POST, PUT e DELETE; o dashboard aceita GET. POST e PUT recebem JSON. Para atualizar ou excluir um registro, informe `id` na query string.

## Testes

```bash
php tests/integration.php
```

Use um banco novo com nome terminado em `_test`. O teste verifica acesso à API, validação de entrada e cadastro/exclusão de cliente. Também é executado pelo GitHub Actions.
