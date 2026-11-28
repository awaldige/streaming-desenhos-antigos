# Desenhos Antigos Streaming

Plataforma web para explorar desenhos animados clássicos, com uma experiência de navegação inspirada nos serviços modernos de streaming.

**Demonstração:** https://streaming-desenhos-antigos.onrender.com/

Desenvolvido como projeto de portfólio da **AW TECHNOLOGY**, o sistema reúne catálogo de desenhos, pesquisa, reprodução de vídeos e gerenciamento de conteúdo.

## Funcionalidades

- Catálogo organizado por décadas.
- Cards com imagens e informações dos desenhos.
- Banner dinâmico com detalhes do desenho selecionado.
- Pesquisa por nome e descrição.
- Seleção do resultado pelo botão de pesquisa ou tecla Enter.
- Player de vídeo com indicador de carregamento.
- Interface responsiva.
- Animações e efeitos visuais.
- Cadastro e autenticação de usuários.
- Gerenciamento de perfil e conta.
- Área administrativa para gerenciamento do catálogo.
- Cadastro, edição e exclusão de desenhos.
- Proteção CSRF nas operações administrativas.

## Tecnologias

| Tecnologia | Utilização |
|---|---|
| HTML5 | Estrutura da aplicação |
| CSS3 | Estilização e responsividade |
| JavaScript | Interações e funcionalidades |
| PHP 8.2 | Backend e API |
| MySQL | Banco de dados |
| MySQLi | Comunicação com o banco |
| Docker | Ambiente com Apache e PHP |
| Render | Hospedagem da demonstração |
| Aiven | Banco de dados do ambiente hospedado |

## Estrutura do projeto

```text
streaming-desenhos-antigos/
├── api/
│   ├── cadastrar.php
│   ├── cadastrar_desenho.php
│   ├── conexao.php
│   ├── conexao_nova.php
│   ├── config.local.php.example
│   ├── desenhos.php
│   ├── editar_desenho.php
│   ├── excluir_desenho.php
│   ├── gestao_conta.php
│   ├── login.php
│   ├── logout.php
│   ├── me.php
│   └── sessao.php
├── imagens/
├── .gitignore
├── banco.sql
├── Dockerfile
├── index.html
├── script.js
├── style.css
└── README.md
```

## Requisitos

- PHP 8.2 ou superior.
- MySQL.
- Extensão PHP `mysqli`.
- Extensão PHP `mbstring`.
- Navegador atualizado.

## Configuração local

### 1. Clonar o repositório

```bash
git clone https://github.com/awaldige/streaming-desenhos-antigos.git
cd streaming-desenhos-antigos
```

### 2. Configurar o banco de dados

Crie um banco de dados MySQL e importe o arquivo `banco.sql` para criar a estrutura necessária.

### 3. Configurar a conexão

Copie o arquivo de exemplo:

```text
api/config.local.php.example
```

Crie uma cópia com o nome:

```text
api/config.local.php
```

Preencha os dados da conexão do seu ambiente local. Exemplo:

```php
<?php
return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'NOME_DO_BANCO',
    'username' => 'USUARIO_DO_BANCO',
    'password' => 'SUA_SENHA',
    'ssl' => false,
];
```

**Importante:** o arquivo `api/config.local.php` contém dados privados de conexão e não deve ser enviado ao GitHub.

Em ambientes de hospedagem, configure os dados fornecidos pelo provedor e habilite SSL quando exigido.

### 4. Iniciar o servidor local

Na pasta do projeto, execute:

```bash
php -S localhost:8000
```

Acesse no navegador:

```text
http://localhost:8000
```

## API e gerenciamento

| Arquivo | Responsabilidade |
|---|---|
| `desenhos.php` | Consulta o catálogo de desenhos |
| `cadastrar.php` | Cadastro de usuários |
| `login.php` | Autenticação de usuários |
| `logout.php` | Encerramento da sessão |
| `me.php` | Consulta da sessão atual |
| `sessao.php` | Controle de sessão, permissões e proteção CSRF |
| `cadastrar_desenho.php` | Cadastro de desenhos |
| `editar_desenho.php` | Edição de desenhos |
| `excluir_desenho.php` | Exclusão de desenhos |
| `gestao_conta.php` | Gerenciamento de dados e conta do usuário |

## Segurança

O projeto utiliza medidas de proteção, incluindo:

- Arquivo de configuração local separado do código versionado.
- `.gitignore` para evitar o envio de configurações privadas e arquivos temporários.
- Consultas preparadas para operações com o banco de dados.
- Controle de sessões e permissões de usuários.
- Validação de acesso administrativo.
- Proteção CSRF nas operações administrativas.
- Tratamento de erros de conexão sem exibir detalhes internos ao visitante.

## Objetivo do projeto

O Desenhos Antigos Streaming foi desenvolvido como projeto de portfólio da AW TECHNOLOGY, demonstrando a aplicação de tecnologias de desenvolvimento web na construção de uma plataforma de catálogo e reprodução de vídeos.

O projeto reúne interface moderna, organização de conteúdo, recursos de pesquisa, autenticação e gerenciamento administrativo.

## Autor

**André Waldige**

**AW TECHNOLOGY**

GitHub: https://github.com/awaldige

Portfólio: https://andre-waldige.vercel.app/

## Licença e direitos autorais

Projeto desenvolvido para fins de estudo, demonstração e portfólio.

Os direitos autorais de desenhos, personagens, imagens, vídeos e demais conteúdos de terceiros pertencem aos respectivos titulares.