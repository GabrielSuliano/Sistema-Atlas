# Aplicação do Sistema Atlas

Veja o [README principal](../README.md) para instalar, configurar as credenciais e executar os testes.

`public/app.js` envia as requisições ao controlador em `api/index.php`. A conexão PDO fica em `config/banco.php` e recebe as variáveis `DB_*` do ambiente.

O modelo relaciona clientes, oportunidades e atividades. Excluir um cliente também exclui suas oportunidades e as atividades vinculadas, conforme as chaves estrangeiras do banco.

O arquivo `database/schema.sql` recria as tabelas e apaga os dados existentes. Use-o somente para preparar um banco de desenvolvimento novo.
