# Loja de Informática

Projeto final da UC00623 – Programar com Sistemas de Inteligência Artificial.

Aplicação web de uma loja de informática desenvolvida em PHP e MySQL/MariaDB, com catálogo de produtos, carrinho de compras e área de gestão de produtos e stock. O desenvolvimento conta com o apoio de Inteligência Artificial (ver [AI-LOG.md](AI-LOG.md)).

> **Estado:** em desenvolvimento. As funcionalidades indicadas como *planeadas* ainda não estão implementadas.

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
- Catálogo público com paginação e página de detalhe do produto.
- Carrinho de compras com validação de stock e cálculo do IVA (23%).
- Painel de gestão (administrador) com pesquisa, filtro por categoria, ordenação e indicação de stock baixo (≤ 5) e esgotado.
- Adicionar, editar e eliminar produtos, com upload seguro de imagem e prevenção de imagens órfãs em caso de erro.
- Área de administração com estatísticas da loja e lista de utilizadores.
- Exportação da lista de produtos para PDF, restrita a administradores autenticados.
- Tratamento seguro de erros na ligação à base de dados (`HTTP 503` sem exposição de detalhes técnicos).

### Planeadas

- Catálogo com 80 a 100 produtos fictícios realistas, distribuídos por 12 categorias.
- Pesquisa e filtros no catálogo público.
- Alertas de stock baixo e ajuste rápido de stock.
- Finalização da compra e registo de encomendas, com abate automático de stock.
- Consulta de encomendas na área de administração.

## Estrutura do projeto

```
loja/
├── Base_de_dados/       Script SQL para importação (a adicionar)
├── uploads/             Imagens dos produtos
├── vendor/              Dependências do Composer (não incluídas no repositório)
├── catalogo.php         Catálogo público
├── produto.php          Detalhe do produto
├── carrinho.php         Carrinho de compras
├── painel.php           Painel de gestão de produtos
├── admin.php            Área de administração
├── ligaBD.php           Ligação à base de dados
├── composer.json        Dependências do projeto
└── ...
```

## Instalação (XAMPP)

1. Instalar o XAMPP com PHP 8.1 ou superior.
2. Colocar o projeto em `C:\xampp\htdocs\loja`, por exemplo:
   ```
   git clone https://github.com/felippeantunes/Loja-Informatica-PHP.git loja
   ```
3. Na pasta do projeto, instalar as dependências:
   ```
   composer install
   ```
4. Iniciar o Apache e o MySQL no painel de controlo do XAMPP.
5. No DBeaver, ligar ao servidor MySQL/MariaDB e importar o script SQL da pasta `Base_de_dados/` (o script será adicionado numa próxima etapa).
6. Confirmar os dados de ligação em `ligaBD.php`:

   | Parâmetro | Valor por omissão |
   |---|---|
   | Servidor | `127.0.0.1` |
   | Porta | `3307` (alterar para `3306` se for a porta do MySQL no XAMPP) |
   | Utilizador | `root` |
   | Palavra-passe | *(vazia)* |
   | Base de dados | `loja_informatica` |

7. Abrir no browser: http://localhost/loja/catalogo.php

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

## Contas de demonstração

As contas de demonstração (administrador e cliente) serão definidas no novo script SQL e documentadas nesta secção.

## Entrega

- O ZIP final não pode ultrapassar 20 MB (objetivo: abaixo de 15 MB).
- A pasta `vendor/` não é incluída no repositório nem no ZIP; as dependências instalam-se com `composer install`.
- As imagens dos produtos são otimizadas para manter o projeto leve.

## Utilização de Inteligência Artificial

Os prompts, as decisões e as correções feitas com apoio de IA estão registados em [AI-LOG.md](AI-LOG.md).

## Autor

Felippe Antunes Perrut

Projeto desenvolvido no âmbito do curso Técnico/a de Desenvolvimento de Software.
