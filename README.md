# Sistema Atlas

CRM comercial full stack em PHP, MySQL, HTML, CSS e JavaScript puro. O projeto oferece uma interface para gerenciar clientes, oportunidades comerciais, atividades de follow-up e indicadores de pipeline.

O codigo principal esta na pasta:

```text
sistema-atlas/
```

## Recursos

- Cadastro, edicao, listagem e exclusao de clientes.
- Cadastro e gestao de oportunidades comerciais.
- Controle de atividades de follow-up.
- Dashboard com metricas de clientes, oportunidades, pipeline e pendencias.
- API PHP com respostas JSON padronizadas.
- Banco relacional MySQL com script SQL.
- Validacoes de entrada, headers de seguranca e rate limit simples.

## Stack

- PHP 8+
- MySQL ou MariaDB
- PDO
- HTML5
- CSS3
- JavaScript
- XAMPP para ambiente local

## Estrutura

```text
sistema-atlas/
├── api/          # Endpoints PHP
├── config/       # Conexao com banco
├── database/     # Script SQL
└── public/       # Interface web
```

## Como rodar no XAMPP

1. Copie a pasta `sistema-atlas` para `C:\xampp\htdocs\sistema-atlas`.
2. Inicie Apache e MySQL no XAMPP.
3. Abra `http://localhost/phpmyadmin`.
4. Importe o arquivo `sistema-atlas/database/schema.sql`.
5. Acesse:

```text
http://localhost/sistema-atlas/public/
```

## Configuracao do banco

Arquivo:

```text
sistema-atlas/config/banco.php
```

Padrao local:

- Host: `127.0.0.1`
- Porta: `3306`
- Banco: `sistema_atlas`
- Usuario: `root`
- Senha: vazia

## API

Endpoint principal:

```text
sistema-atlas/api/index.php
```

Entidades suportadas:

- `clientes`
- `oportunidades`
- `atividades`
- `dashboard`

Exemplo:

```text
GET /sistema-atlas/api/index.php?entidade=dashboard
```

## Status

Projeto de portfolio com foco em CRUD, dashboard comercial, organizacao full stack e boas praticas basicas de backend.

## Arquitetura, API e banco

`public/app.js` envia JSON ao front controller `api/index.php`, que valida entradas e usa `config/banco.php` para acessar MySQL via PDO. A API exige autenticação administrativa configurada no ambiente. Sem configuração, recusa acesso com 503; sem credenciais válidas, responde 401.

```mermaid
erDiagram
  clientes ||--o{ oportunidades : possui
  oportunidades ||--o{ atividades : possui
```

As FKs usam atualização/exclusão em cascata. **`database/schema.sql` contém `DROP TABLE` e recria tabelas**: use somente em banco local descartável após leitura. Não é migration incremental e não foi executado nesta auditoria.

`api/index.php?entidade=...` aceita GET/POST/PUT/DELETE para `clientes`, `oportunidades`, `atividades`; atualização/exclusão usam `id` na query string. `dashboard` aceita GET. POST/PUT recebem JSON. Exemplo: `GET /sistema-atlas/api/index.php?entidade=clientes`.

## Configuração efetiva

Requer PHP 8+, PDO MySQL e mbstring. Configure `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `ADMIN_USER` e `ADMIN_PASSWORD_HASH` no processo PHP. `.env.example` é apenas referência; não há loader dotenv. Gere o hash com `password_hash` para uma senha exclusiva, sem versioná-lo. Os arquivos `.htaccess` anteriormente mencionados no README interno não estão versionados; a proteção de `config/` e do SQL depende da configuração real do servidor.

## Testes e evolução

Há teste de integração HTTP/MySQL para controle de acesso e leitura/criação/exclusão de cliente. Autenticação HTTP Basic exige HTTPS fora do loopback; configure corretamente o servidor/proxy e limite tentativas. Sem deploy verificado. Perfis individuais e auditoria de ações continuam como evolução. Não há licença versionada.

Para autenticar, abra `sistema-atlas/api/index.php?entidade=dashboard` no navegador; depois volte ao painel. As credenciais são verificadas pelo servidor. O teste `php tests/integration.php` exige banco novo com nome terminado em `_test`.
