# Sistema de Autenticação — PHP e MySQL

Projeto desenvolvido em PHP com PDO e MariaDB/MySQL, executado no GitHub Codespaces. A aplicação permite cadastrar usuários, entrar no sistema, alterar a senha e excluir a própria conta.

## Funcionalidades

- Cadastro de usuários com validação de e-mail.
- Login com verificação segura de senha usando `password_verify()`.
- Armazenamento de senhas como hash usando `password_hash()`, sem salvar a senha original.
- Alteração da senha da conta autenticada.
- Exclusão da própria conta.
- Encerramento da sessão (logout).
- Consultas preparadas com PDO, placeholders e `bindParam()` para manipulação dos dados.

## Estrutura do projeto

- `.devcontainer/`: configuração do ambiente do Codespaces.
- `htdocs/`: arquivos PHP e CSS da aplicação (raiz pública do Apache).
  - `conecta.php`: inicia a sessão e conecta ao banco.
  - `index.php`: tela de login.
  - `cadastro.php`: cadastro de usuários.
  - `inicio.php`: página acessível após o login.
  - `senha.php`: alteração de senha.
  - `excluir_conta.php`: exclusão da conta autenticada.
  - `sair.php`: encerramento da sessão.
  - `topo.php` e `rodape.php`: estrutura HTML compartilhada.
  - `estilo.css`: estilos da aplicação.
- `backup.sql`: exportação da estrutura do banco de dados.

## Ambiente

O template do Codespaces fornece:

- PHP 8.2 com Apache.
- MariaDB/MySQL no mesmo container.
- phpMyAdmin.
- Cliente `mysql` no terminal.

Os serviços do Apache e do MariaDB são iniciados automaticamente quando o Codespace abre.

## Como executar no GitHub Codespaces

1. Abra este repositório e crie um Codespace pela opção **Code → Codespaces → Create codespace on main**.
2. Aguarde a inicialização do ambiente.
3. No terminal do Codespace, crie o banco e a tabela com o comando:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS sistema; USE sistema; CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(255) NOT NULL UNIQUE, senha VARCHAR(255) NOT NULL);"
```

4. Abra a aba **Ports**, localize a porta **80** e clique em **Open in Browser**.
5. A aplicação será aberta na URL encaminhada pelo Codespaces.

### Acesso ao phpMyAdmin

Na aba **Ports**, abra a URL da porta 80 e acrescente `/phpmyadmin/`.

No ambiente padrão do template, entre com:

- Usuário: `root`
- Senha: em branco

## Banco de dados

O banco utilizado pela aplicação se chama `sistema` e contém a tabela `usuarios`:

| Campo | Tipo | Restrições |
|---|---|---|
| `id` | INT | Chave primária e incremento automático |
| `email` | VARCHAR(255) | Único e obrigatório |
| `senha` | VARCHAR(255) | Obrigatório; armazena o hash da senha |

A conexão PHP utiliza o host `127.0.0.1`, porta `3306`, usuário `root`, senha vazia e banco `sistema`, conforme a configuração do Codespaces deste template.

## Segurança

- As consultas ao banco utilizam `prepare()`, placeholders e `bindParam()`.
- As senhas são processadas com `password_hash()` no cadastro e na alteração.
- O login valida a senha com `password_verify()`.
- As páginas internas verificam se existe uma sessão autenticada.
- O identificador da sessão é renovado após o login bem-sucedido.

No login com hash, a consulta preparada localiza o usuário pelo e-mail; a senha é verificada em PHP com `password_verify()`, pois não é possível comparar diretamente a senha digitada com o hash por igualdade no SQL.

## Backup e restauração

Para gerar um novo backup do banco no terminal do Codespace:

```bash
mysqldump -u root sistema > backup.sql
```

Para restaurar o backup em um banco já criado:

```bash
mysql -u root sistema < backup.sql
```

O arquivo `backup.sql` incluído neste repositório contém a estrutura da tabela e não inclui contas de teste. Não publique dados pessoais nem credenciais reais em um repositório público.

## Verificação de sintaxe PHP

Para verificar a sintaxe de todos os arquivos PHP:

```bash
for arquivo in htdocs/*.php; do php -l "$arquivo" || exit 1; done
```
