# 📺 Streaming Desenhos Antigos

Plataforma web desenvolvida para apresentar e organizar um catálogo de desenhos animados clássicos, combinando uma interface intuitiva com recursos de consulta e gerenciamento de conteúdo.

O projeto foi desenvolvido com tecnologias web e integra frontend, backend e banco de dados, servindo como demonstração prática de desenvolvimento Full Stack.

---

## 🌐 Demonstração Online

🔗 **Acesse o projeto:**

https://streaming-desenhos-antigos.onrender.com/

> A disponibilidade da demonstração depende do estado atual do serviço de hospedagem.

---

## ✨ Funcionalidades

### 🎬 Catálogo de Desenhos

* Exibição organizada dos desenhos cadastrados.
* Consulta de informações dos títulos.
* Busca de conteúdo, conforme implementada na aplicação.
* Organização do catálogo para facilitar a navegação.

### 👤 Contas de Usuário

* Recursos de cadastro e autenticação, conforme disponíveis na versão atual.
* Integração das funcionalidades de usuário com o backend.

### ⚙️ Gerenciamento de Conteúdo

* Operações de gerenciamento dos registros do catálogo, conforme implementadas.
* Integração entre a interface e os dados armazenados.
* Organização dos recursos administrativos disponíveis.

---

## 🛠️ Tecnologias Utilizadas

| Tecnologia     | Utilização                                                |
| -------------- | --------------------------------------------------------- |
| **HTML5**      | Estrutura das páginas                                     |
| **CSS3**       | Estilização e apresentação visual                         |
| **JavaScript** | Interatividade e comunicação com a aplicação              |
| **PHP**        | Processamento no servidor                                 |
| **MySQL**      | Armazenamento e consulta de dados                         |
| **Cloudinary** | Armazenamento de imagens, conforme integração configurada |
| **Render**     | Hospedagem da aplicação, conforme implantação atual       |
| **Aiven**      | Serviço de banco de dados, conforme configuração atual    |

---

## 🏗️ Arquitetura da Aplicação

O projeto combina diferentes componentes:

* **Frontend:** interface utilizada pelo visitante.
* **Backend:** processamento das requisições e comunicação com o banco de dados.
* **Banco de dados:** persistência das informações do catálogo e dos demais registros.
* **Serviços externos:** recursos de hospedagem e armazenamento de imagens, conforme a configuração implantada.

---

## 📂 Estrutura do Projeto

A estrutura principal do repositório inclui:

```text
streaming-desenhos-antigos/
├── api/
├── imagens/
├── index.html
├── script.js
├── style.css
├── Dockerfile
├── banco.sql
├── desenhosantigos.mwb
└── README.md
```

### Principais arquivos e diretórios

* **`api/`** — arquivos relacionados ao backend e aos endpoints da aplicação.
* **`imagens/`** — imagens utilizadas pelo projeto.
* **`index.html`** — estrutura principal da interface.
* **`script.js`** — interações e funcionalidades do frontend.
* **`style.css`** — estilos visuais da aplicação.
* **`Dockerfile`** — configuração de construção de imagem Docker, se utilizada no processo de implantação.
* **`banco.sql`** — script SQL relacionado à estrutura do banco de dados.
* **`desenhosantigos.mwb`** — arquivo do modelo de dados.

> Confira a árvore de arquivos no GitHub antes de publicar esta seção, pois a estrutura pode mudar conforme a evolução do projeto.

---

## 🚀 Como Executar Localmente

### 1. Clonar o repositório

```bash
git clone https://github.com/awaldige/streaming-desenhos-antigos.git
```

### 2. Entrar na pasta

```bash
cd streaming-desenhos-antigos
```

### 3. Preparar o ambiente

Instale e configure um ambiente compatível com as tecnologias utilizadas, incluindo PHP, servidor web e MySQL.

### 4. Configurar o banco de dados

* Crie um banco de dados MySQL local.
* Verifique o arquivo `banco.sql` e importe a estrutura e os dados necessários.
* Configure as credenciais de conexão conforme o arquivo utilizado pelo backend.

### 5. Configurar o backend

Consulte os arquivos dentro de `api/` para identificar o ponto de entrada da aplicação, as rotas e as configurações necessárias.

Ajuste também as URLs utilizadas pelo frontend para apontar para o ambiente local.

### 6. Executar o projeto

Inicie o servidor web, o backend e o banco de dados conforme a configuração da aplicação.

> As etapas exatas dependem das instruções de inicialização presentes no backend. Não compartilhe credenciais ou senhas no repositório.

---

## 🧠 Destaques Técnicos

* Integração entre frontend e backend.
* Desenvolvimento de endpoints para comunicação entre componentes.
* Persistência de informações em banco de dados relacional.
* Organização de recursos por meio de uma API.
* Integração com serviços externos, conforme a configuração atual.
* Separação entre interface, processamento e armazenamento de dados.

---

## 🔮 Possíveis Melhorias Futuras

* Aprimoramento dos filtros e da pesquisa.
* Melhorias de acessibilidade e responsividade.
* Otimização do carregamento de imagens.
* Melhorias de monitoramento e tratamento de erros.
* Ampliação dos recursos administrativos.
* Testes automatizados para os principais fluxos.
* Documentação técnica dos endpoints.

*Os itens desta seção são sugestões de evolução, não funcionalidades garantidas da versão atual.*

---

## 🎯 Objetivo do Projeto

O **Streaming Desenhos Antigos** foi desenvolvido como projeto de portfólio para demonstrar conhecimentos em desenvolvimento web Full Stack, integração entre componentes, persistência de dados e organização de aplicações web.

---

## 👨‍💻 Autor

**André Waldige**

Desenvolvedor Full Stack — **AW TECHNOLOGY**

GitHub: https://github.com/awaldige

---

## 📄 Licença

Consulte o arquivo de licença do repositório, caso disponível, para verificar as condições de uso e distribuição do projeto.
