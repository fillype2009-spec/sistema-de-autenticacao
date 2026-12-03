# Sistema de Autenticação

Trabalho de desenvolvimento de um sistema simples de cadastro e login usando PHP e MySQL.

## O que o sistema faz

- Cadastra usuários com e-mail e senha.
- Permite entrar e sair da conta.
- Permite alterar a senha.
- Permite excluir a própria conta.

As senhas são salvas em formato de hash com `password_hash()` e conferidas no login com `password_verify()`. O sistema também usa consultas preparadas com PDO para evitar SQL Injection.

## Arquivos

Os arquivos do site ficam na pasta `htdocs`:

- `index.php`: tela de login.
- `cadastro.php`: cadastro de usuário.
- `inicio.php`: página inicial depois do login.
- `senha.php`: alteração de senha.
- `excluir_conta.php`: exclusão da conta.
- `sair.php`: encerra a sessão.
- `conecta.php`: conexão com o banco de dados.
- `topo.php` e `rodape.php`: partes compartilhadas das páginas.
- `estilo.css`: estilos do site.

O arquivo `backup.sql`, na pasta principal, contém a estrutura do banco de dados.

## Como executar

O projeto foi feito para rodar no GitHub Codespaces.

1. Abra o repositório e crie um Codespace na branch `main`.
2. No terminal, crie o banco e a tabela:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS sistema; USE sistema; CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(255) NOT NULL UNIQUE, senha VARCHAR(255) NOT NULL);"
```

3. Na aba **Ports**, abra a porta 80 no navegador.

## Banco de dados

O banco se chama `sistema` e usa a tabela `usuarios`, com os campos:

- `id`: identificador do usuário.
- `email`: e-mail cadastrado, sem repetição.
- `senha`: hash da senha.

## Backup

Para gerar outro backup pelo terminal:

```bash
mysqldump -u root sistema > backup.sql
```

Para importar o backup:

```bash
mysql -u root sistema < backup.sql
```
