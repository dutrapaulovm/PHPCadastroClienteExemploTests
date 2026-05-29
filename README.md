# Cadastro de Clientes - Arquitetura MVC com PHP Puro

Este projeto foi desenvolvido como exemplo acadêmico para a disciplina de Engenharia de Software. É uma aplicação web de Cadastro de Clientes construída do zero, aplicando o padrão de arquitetura **MVC (Model-View-Controller)** utilizando **PHP Puro**, com foco em boas práticas, separação de responsabilidades e código testável.

A interface gráfica foi desenhada usando o **Bootstrap 5**, entregando um layout limpo, agradável e responsivo.

---

## 🛠️ Tecnologias e Padrões Utilizados

*   **Linguagem**: PHP (>= 8.0)
*   **Banco de Dados**: SQLite (escolhido por não precisar de um servidor de banco de dados rodando em background. Os dados ficam salvos num arquivo local).
*   **Acesso a Dados**: PDO (PHP Data Objects).
*   **Interface**: HTML5, CSS3 e Bootstrap 5 (via CDN).
*   **Testes Unitários**: PHPUnit.
*   **Arquitetura**: Padrão MVC. O repositório possui duas versões: uma utilizando Autoloading simplificado baseado na PSR-4 e outra com carregamento manual de classes (sem autoload).

---

## 📂 Estrutura do Projeto

O repositório agora está dividido em dois subprojetos independentes para fins didáticos:

```text
/
├── CadastroClienteAutoLoad/ # Versão original utilizando Autoloading (PSR-4)
│   ├── public/              # Document Root, onde a aplicação começa (Front Controller)
│   ├── src/                 # Código-fonte da aplicação (MVC)
│   ├── database/            # Onde o banco de dados SQLite é gerado
│   ├── tests/               # Testes unitários focados na camada de Modelo
│   └── phpunit.phar         # Executor do PHPUnit
├── CadastroCliente/         # Versão utilizando inclusão manual (require_once) sem autoload
│   ├── public/              # Document Root, onde a aplicação começa (Front Controller)
│   ├── src/                 # Código-fonte da aplicação (MVC)
│   ├── database/            # Onde o banco de dados SQLite é gerado
│   ├── tests/               # Testes unitários focados na camada de Modelo
│   └── phpunit.phar         # Executor do PHPUnit
└── README.md                # Este arquivo
```

---

## 🚀 Como Instalar e Executar

Este projeto não exige uma estrutura pesada (como XAMPP, Apache ou MySQL) para rodar, graças ao banco SQLite e ao servidor embutido do próprio PHP.

### Pré-requisitos
1. Ter o **PHP** instalado na sua máquina (recomendado versão 8.0 ou superior).
2. Garantir que as extensões `pdo_sqlite` e `openssl` estejam ativadas no seu arquivo `php.ini`.

### Passos para rodar a aplicação:

1. **Abra o terminal** e navegue até a pasta principal do projeto:
   ```bash
   # Para executar a versão sem autoload:
   cd D:\OneDrive\Projetos\PHPProjects\CadastroCliente\CadastroCliente

   # OU, para executar a versão com autoload:
   cd D:\OneDrive\Projetos\PHPProjects\CadastroCliente\CadastroClienteAutoLoad
   ```

2. **Inicie o servidor embutido do PHP**:
   ```bash
   php -S localhost:8000 -t public
   ```

3. **Acesse a aplicação no navegador**:
   Abra o seu navegador de preferência e digite o endereço: `http://localhost:8000`.

*Nota: Na primeira vez que você rodar a aplicação e interagir com ela, o sistema automaticamente criará a tabela e o arquivo do banco de dados na pasta `database/`.*

---

## 🧪 Como Executar os Testes Unitários

Testes unitários são essenciais na Engenharia de Software para garantir a qualidade de componentes individuais. Neste projeto, utilizamos o PHPUnit para atestar as operações de CRUD da entidade principal (`Client`).

O arquivo do framework de testes (`phpunit.phar`) e o ambiente (`bootstrap.php`) já estão configurados em ambas as versões. Para realizar a bateria de testes, abra um terminal na raiz da versão que deseja testar (ex: `CadastroCliente` ou `CadastroClienteAutoLoad`) e execute o comando:

```bash
php phpunit.phar --bootstrap tests/bootstrap.php tests/
```

Se tudo ocorrer como o esperado, você visualizará uma resposta parecida com esta, indicando sucesso em todos os testes e asserções:
```text
OK (4 tests, 7 assertions)
```

---
*Projeto educacional criado para validação de conceitos de arquitetura, organização de código e teste automatizado em PHP.*
