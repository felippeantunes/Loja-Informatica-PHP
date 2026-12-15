# Loja de Informática

Projeto final da UC00623 – Programar com Sistemas de Inteligência Artificial.

Aplicação web de uma loja de informática desenvolvida em PHP e MySQL/MariaDB, com catálogo de produtos, carrinho de compras e área de gestão de produtos e stock. O desenvolvimento contou com o apoio de Inteligência Artificial (ver [AI-LOG.md](AI-LOG.md)).

## Tecnologias

- PHP 8.1 ou superior (testado com PHP 8.5 no XAMPP)
- MySQL / MariaDB (testado com MariaDB 10.11)
- HTML5 e CSS3 (JavaScript apenas quando necessário)
- Composer (PHPMailer e Dompdf)
- DBeaver para gestão da base de dados

## Funcionalidades

### Implementadas

- Registo de utilizadores com validação e email de boas-vindas (com proteção contra ausência da configuração SMTP externa).
- Início e fim de sessão, com bloqueio temporário após 5 tentativas falhadas e término de sessão (`logout.php`) via `POST` com proteção CSRF.
- Recuperação e redefinição da palavra-passe por email (link válido durante 1 hora, construído a partir de uma URL base configurada e validada).
- Proteção CSRF em todos os formulários e operações `POST` da aplicação.
- Catálogo público com paginação, cartões responsivos, placeholders vetoriais por categoria e página de detalhe do produto.
- Chatbox flutuante com Inteligência Artificial (canto inferior direito em `catalogo.php`, `produto.php` e `carrinho.php`):
  - Interface moderna e responsiva (computador e telemóvel), indicador animado de resposta, histórico de conversa na sessão e cartões de produtos recomendados com ligação direta.
  - Consulta segura apenas de leitura na tabela `produto` (preços, marcas, categorias e stock), sem permitir execução de SQL do utilizador e sem inventar produtos ou funcionalidades inexistentes.
  - Proteção CSRF, validação de entrada e limite de pedidos por minuto; chave da API mantida exclusivamente no servidor.
  - Modo de reserva automático sobre a base de dados real quando a chave API não está configurada.
- Botão **Home** com ícone de casa na barra de navegação superior (`cabecalho.php`), consistente em todas as páginas principais.
- Carrinho de compras com validação de stock e cálculo do IVA (23%).
- Painel de gestão (administrador) com pesquisa, filtro por categoria, ordenação e indicação de stock baixo (≤ 5) e esgotado.
- Adicionar, editar e eliminar produtos, com upload seguro de imagem e prevenção de imagens órfãs em caso de erro.
- Área de administração com estatísticas da loja e lista de utilizadores.
- Exportação da lista de produtos para PDF, restrita a administradores autenticados.
- Tratamento seguro de erros na ligação à base de dados (`HTTP 503` sem exposição de detalhes técnicos).

### Funcionalidades ainda não implementadas

- Finalização de compras (`finalizar_compra.php`, atualmente referido no botão do carrinho) e registo de encomendas na base de dados com abate automático de stock.
- Consulta e gestão de encomendas na área de administração.
- Pesquisa e filtros no catálogo público (`catalogo.php`).
- Expansão do catálogo para 80 a 100 produtos com imagens otimizadas por produto.
- Secção dedicada de alertas de stock baixo e ajuste rápido de stock no backoffice.
- Página `index.php` na raiz (o acesso inicial é feito diretamente por `catalogo.php`).

## Estrutura do projeto

```
loja/
├── Base_de_dados/
│   └── loja_informatica.sql   Script SQL limpo para criar e importar a base de dados
├── uploads/                   Imagens dos produtos
├── vendor/                    Dependências do Composer (instaladas via composer install)
├── catalogo.php               Catálogo público (ponto de entrada)
├── produto.php                Detalhe do produto
├── carrinho.php               Carrinho de compras
├── chatbot_widget.php         Interface do chatbox flutuante
├── chatbot_api.php            Endpoint seguro do chatbot (BD + API de IA)
├── chatbot.css / chatbot.js   Estilos e lógica do chatbox no navegador
├── ia_config.example.php      Modelo de configuração da API de IA (sem credenciais)
├── painel.php                 Painel de gestão de produtos (administrador)
├── admin.php                  Área de administração e estatísticas
├── ligaBD.php                 Ligação à base de dados
├── estilo.css                 Folha de estilos unificada da loja
├── composer.json              Dependências do projeto
└── ...
```

## Instalação e execução (XAMPP e DBeaver)

1. Instalar o **XAMPP** com PHP 8.1 ou superior (testado com PHP 8.5) e o **Composer**.
2. Colocar o projeto em `C:\xampp\htdocs\loja` (extraindo o ZIP de entrega ou clonando o repositório):
   ```
   git clone https://github.com/felippeantunes/Loja-Informatica-PHP.git loja
   ```
3. Na pasta `C:\xampp\htdocs\loja`, instalar as dependências PHP:
   ```
   composer install
   ```
4. Abrir o painel de controlo do **XAMPP** e iniciar os módulos **Apache** e **MySQL**.
   - Este projeto está configurado para a porta **`3307`** no MySQL/MariaDB. Se o teu XAMPP usar a porta predefinida `3306`, podes configurar o MySQL do XAMPP na porta `3307` ou alterar `$porta = 3307;` para `3306` em `ligaBD.php`.
5. Confirmar os parâmetros de ligação em `ligaBD.php`:

   | Parâmetro | Valor por omissão |
   |---|---|
   | Servidor | `127.0.0.1` |
   | Porta | `3307` (alterar para `3306` se for a porta do MySQL no XAMPP) |
   | Utilizador | `root` |
   | Palavra-passe | *(vazia)* |
   | Base de dados | `loja_informatica` |

6. Importar a base de dados através do **DBeaver**:
   - Criar/abrir uma ligação MySQL/MariaDB para `127.0.0.1` na porta configurada (`3307` ou `3306`) com utilizador `root`.
   - Abrir o ficheiro `Base_de_dados/loja_informatica.sql` no editor SQL do DBeaver e executar o script completo.
   - O script cria automaticamente a base de dados `loja_informatica`, as tabelas `produto` e `utilizador` (com índices e restrições `CHECK`/`UNIQUE`) e 10 produtos fictícios iniciais para demonstração.
7. Iniciar a aplicação no browser abrindo:
   - `http://localhost/loja/catalogo.php`

### Configuração do Chatbox com IA (OpenAI / alternativa)

O Chatbox utiliza uma API de Inteligência Artificial (OpenAI por omissão, com suporte também para Groq ou Google Gemini) através de PHP `cURL` no servidor. A chave da API **nunca** é exposta no JavaScript nem no navegador e **não** é incluída no repositório nem no ZIP.

Para ativar a API OpenAI:

1. Criar o ficheiro fora do projeto em `C:/xampp/privado/ia_config.php` (ou na raiz do projeto em `config_local.php`, já ignorado pelo `.gitignore`), usando [ia_config.example.php](ia_config.example.php) como modelo:
   ```php
   <?php
   return [
       'provider' => 'openai',
       'api_key'  => 'COLOCA_AQUI_A_TUA_CHAVE_OPENAI',
       'model'    => 'gpt-4o-mini',
   ];
   ```
2. Recarregar a página no browser — o estado no cabeçalho do chatbox passa automaticamente a **`Online · IA ativa (PT)`**.

**Modo de reserva (sem chave API):** se o ficheiro de configuração não existir, se a chave estiver vazia ou se a API externa estiver temporariamente indisponível, o Chatbox continua operacional em **modo de reserva**, respondendo em português de Portugal a partir de consultas preparadas diretas à tabela `produto` da base de dados (mostrando produtos, marcas, categorias, preços e stock reais, com links diretos para os artigos).

### Configuração do email (opcional)

O envio de emails (registo e recuperação da palavra-passe) usa o Mailtrap. As credenciais ficam fora do projeto, no ficheiro `C:/xampp/privado/mailtrap.php`:

```php
<?php
return [
    'username' => 'UTILIZADOR_MAILTRAP',
    'password' => 'PASSWORD_MAILTRAP',
];
```

Este ficheiro não deve ser incluído no repositório nem no ZIP de entrega.

### Configuração opcional da URL base

Os links enviados por email na recuperação da palavra-passe usam uma URL base configurada e validada (por omissão `http://localhost/loja`, sem depender do cabeçalho `HTTP_HOST`). Para usar outro endereço ou porta localmente, pode criar-se o ficheiro `config_local.php` na raiz do projeto (ignorado pelo `.gitignore`):

```php
<?php
return [
    'app_base_url' => 'http://localhost:8080/loja',
];
```

## Criação de contas (cliente e administrador)

Por razões de segurança, o script `Base_de_dados/loja_informatica.sql` não inclui contas nem palavras-passe predefinidas. Para criar utilizadores numa instalação limpa:

1. **Criar conta de cliente (`permit = 0`):**
   - Aceder a `http://localhost/loja/registo.php` e preencher o formulário de registo.
   - A palavra-passe escolhida é encriptada automaticamente em PHP com `password_hash()`.
2. **Promover uma conta a administrador (`permit = 1`):**
   - Depois de criar uma conta através de `registo.php`, executar no DBeaver (na base de dados `loja_informatica`) o comando SQL abaixo, substituindo `NOME_DO_UTILIZADOR` pelo username registado:
   ```sql
   UPDATE `utilizador` SET `permit` = 1 WHERE `username` = 'NOME_DO_UTILIZADOR';
   ```
   - A partir desse momento, ao iniciar sessão em `http://localhost/loja/login.php`, a conta tem acesso ao painel de gestão (`painel.php`), à administração (`admin.php`) e à exportação PDF (`exporta_produtos_pdf.php`).

## Entrega

- O ZIP final não pode ultrapassar 20 MB (objetivo: abaixo de 15 MB).
- A pasta `vendor/` não é incluída no repositório nem no ZIP; as dependências instalam-se com `composer install`.
- As imagens dos produtos são otimizadas para manter o projeto leve.

## Utilização de Inteligência Artificial

Os prompts, as decisões e as correções feitas com apoio de IA estão registados em [AI-LOG.md](AI-LOG.md).

## Autor

Felippe Antunes Perrut

Projeto desenvolvido no âmbito do curso Técnico/a de Desenvolvimento de Software.
