# StockControl

## Sistema de Controle de Estoque

### 1. Apresentação

O sistema tem como objetivo facilitar o gerenciamento de produtos em estoque, permitindo cadastrar, visualizar, editar, excluir e acompanhar os produtos cadastrados.

### 2. Integrantes

- Integrante 1: Natalia Suellen B. de Lima
- Integrante 2: Samylla Alexandrino da Silva
- Integrante 3: Giulia Beatriz Dos Santos L.
- Integrante 4: Ingrid Correia Barbosa Campelo.
- Integrante 5: Richarlison Barbosa de Souza.

### 3. Tecnologias utilizadas

- PHP 8.4
- CodeIgniter 4
- MySQL
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Chart.js
- Visual Studio Code
- MySQL Workbench

### 4. Funcionalidades

O sistema possui as seguintes funcionalidades:

**Gerenciamento de produtos**
- Cadastro de produtos.
- Listagem de produtos cadastrados.
- Edição de produtos.
- Exclusão de produtos.
- Validação dos campos obrigatórios.

**Controle de estoque**
- Identificação de produtos disponíveis.
- Identificação de produtos com estoque baixo.
- Identificação de produtos sem estoque.
- Pesquisa de produtos pelo nome.
- Filtro por categoria e situação do estoque.
- Paginação da listagem.

**Painel e relatórios**
- Dashboard com total de produtos cadastrados.
- Exibição da quantidade total de itens em estoque.
- Identificação de produtos com estoque baixo.
- Gráfico de produtos por categoria.
- Gráfico da situação do estoque.
- Relatório com informações dos produtos.
- Cálculo do valor total dos itens em estoque.
- Opção de impressão dos relatórios.

**Autenticação**
- Cadastro de usuários.
- Login e logout.
- Senhas armazenadas com criptografia por hash.
- Proteção das páginas internas para usuários autenticados.

### 5. Banco de dados

Nome do banco de dados: `stockcontrol`

Tabelas utilizadas:

**Tabela produtos**

- `id`: identificador do produto.
- `nome`: nome do produto.
- `descricao`: descrição do produto.
- `preco`: preço do produto.
- `quantidade`: quantidade disponível em estoque.
- `categoria`: categoria do produto.

**Tabela usuarios**

- `id`: identificador do usuário.
- `nome`: nome do usuário.
- `email`: endereço de e-mail.
- `senha`: senha armazenada por meio de hash.
- `criado_em`: data de criação do cadastro.

O projeto acompanha o arquivo `stockcontrol.sql`, com os comandos de criação do banco de dados, da tabela de produtos e inserção de dados iniciais.

A tabela `usuarios` também deve ser criada para utilizar o sistema de autenticação.

### 6. Como instalar e executar o projeto

**Pré-requisitos:**

- PHP instalado.
- Composer instalado.
- MySQL instalado.
- MySQL Workbench.
- CodeIgniter 4.

**Passo 1 – Instalar as dependências**

Na pasta principal do projeto, execute:

```bash
composer install
```

**Passo 2 – Configurar o ambiente**

Configure o arquivo `.env` com a URL base da aplicação e os dados de acesso ao banco de dados MySQL.

Não compartilhe o arquivo `.env`, pois ele contém informações de configuração e acesso.

**Passo 3 – Configurar o banco de dados**

Abra o MySQL Workbench.

Abra o arquivo `stockcontrol.sql` e execute o script para criar o banco de dados e a tabela de produtos.

Caso a tabela `usuarios` ainda não esteja no script, execute também o comando de criação dessa tabela.

**Passo 4 – Executar o projeto**

No terminal, dentro da pasta principal do projeto, execute:

```bash
php spark serve
```

**Passo 5 – Acessar o sistema**

Abra o navegador e acesse:

http://localhost:8080/cadastro

Realize o cadastro de usuário e, em seguida, faça login para acessar o sistema.

### 7. Considerações finais

Durante o desenvolvimento, foram utilizados conceitos de programação PHP, padrão MVC do CodeIgniter 4, integração com banco de dados MySQL, autenticação de usuários e desenvolvimento de interfaces web.

O projeto reúne funcionalidades de gerenciamento e controle de estoque em uma aplicação web.