# 📋 Aplicação de Cadastro de Usuários com PHP, MySQL e Docker Compose

Aplicação web simples para gerenciar cadastro de usuários (nome e e-mail) usando PHP, MySQL e Docker Compose.

## 🚀 Recursos

- ✅ Formulário responsivo para cadastro de usuários
- ✅ Validação de dados no backend
- ✅ Armazenamento seguro em MySQL
- ✅ Listagem dinâmica de usuários cadastrados
- ✅ Interface moderna e intuitiva
- ✅ Containerização completa com Docker Compose
- ✅ Preparação de statements para segurança SQL

## 📁 Estrutura do Projeto

```
.
├── docker-compose.yml      # Orquestração dos containers
├── Dockerfile             # Configuração do container PHP
├── php.ini               # Configurações do PHP
├── init.sql              # Script para criar o banco de dados
├── index.php             # Aplicação principal
├── .env                  # Variáveis de ambiente
└── config/
    └── database.php      # Configuração e conexão com MySQL
```

## 📋 Pré-requisitos

- Docker
- Docker Compose

## 🛠️ Como Executar

### 1. Clonar ou baixar o projeto

```bash
cd seu-diretorio-do-projeto
```

### 2. Iniciar os containers

```bash
docker-compose up -d
```

Aguarde alguns segundos para que o MySQL esteja pronto. O docker-compose verificará a saúde do MySQL antes de iniciar o PHP.

### 3. Acessar a aplicação

Abra seu navegador e acesse:

```
http://localhost
```

## 🔧 Configurações

As variáveis de ambiente estão definidas no arquivo `.env`:

- `DB_HOST`: localhost (ou mysql no Docker)
- `DB_USER`: usuario_app
- `DB_PASSWORD`: senha123
- `DB_NAME`: usuarios_db

Para mudar as credenciais, edite o arquivo `.env` e o `docker-compose.yml`.

## 📝 Funcionalidades

### 1. Cadastro de Usuário
- Formulário com campos de Nome e Email
- Validação de email
- Validação de preenchimento obrigatório
- Verificação de email duplicado

### 2. Listagem de Usuários
- Tabela com todos os usuários cadastrados
- Exibição ordenada por data de cadastro (mais recentes primeiro)
- Mostra ID, Nome, Email e Data de Cadastro

### 3. Segurança
- Prepared statements para evitar SQL Injection
- Sanitização de entradas
- Escape de saídas HTML

## 🐳 Comandos Docker Úteis

```bash
# Iniciar os containers em background
docker-compose up -d

# Ver logs em tempo real
docker-compose logs -f

# Ver logs apenas do PHP
docker-compose logs -f php

# Ver logs apenas do MySQL
docker-compose logs -f mysql

# Parar os containers
docker-compose down

# Parar e remover volumes (limpar tudo)
docker-compose down -v

# Acessar o container PHP
docker exec -it php_app_server bash

# Acessar o MySQL via terminal
docker exec -it php_mysql_db mysql -u usuario_app -p usuarios_db
```

## 📊 Banco de Dados

A tabela `usuarios` tem a seguinte estrutura:

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🔐 Segurança

- Validação de entrada no backend
- Prepared statements para prevenir SQL Injection
- Email único (constraint no banco de dados)
- Sanitização de output HTML

## 🐛 Troubleshooting

### Conexão recusada ao MySQL
Verifique se o container MySQL iniciou corretamente:
```bash
docker-compose logs mysql
```

### Página em branco ou erro 500
Verifique os logs do PHP:
```bash
docker-compose logs php
```

### Porta 80 já está em uso
Altere a porta no `docker-compose.yml`:
```yaml
ports:
  - "8080:80"  # Acesse em http://localhost:8080
```

## 📦 Versões

- PHP: 8.1 com Apache
- MySQL: 8.0
- Docker Compose: 3.8

## 📄 Licença

Projeto livre para uso educacional e comercial.

## 👨‍💻 Autor

Desenvolvido como exemplo de aplicação com PHP, MySQL e Docker Compose.
