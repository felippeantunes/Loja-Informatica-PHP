# AI-LOG – Registo de utilização de Inteligência Artificial

**Projeto:** Loja de Informática
**UC:** UC00623 – Programar com Sistemas de Inteligência Artificial
**Ferramenta:** Antigravity (assistente de programação com IA)

Este ficheiro regista os prompts utilizados, os resultados obtidos, as decisões tomadas e as correções feitas durante o desenvolvimento.

---

## 1. Requisitos e plano inicial – 12/12/2026

**Prompt (resumo):** Definição dos objetivos e funcionalidades (catálogo, pesquisa e filtros, gestão de produtos e stock, alertas de stock baixo, carrinho, encomendas), 80 a 100 produtos em 12 categorias, limite de 20 MB para o ZIP e regras de desenvolvimento. Pedido de uma proposta por etapas, sem alterar ficheiros.

**Resultado:** A IA analisou o código e o SQL existentes e propôs um plano por etapas, separando funcionalidades essenciais, melhorias secundárias e funcionalidades fora de âmbito.

**Decisão:** Plano aceite como base de trabalho.

## 2. Análise completa do projeto – 12/12/2026

**Prompt (resumo):** Analisar a estrutura, os ficheiros PHP, a ligação à base de dados, as dependências e o SQL; identificar funcionalidades incompletas, erros, vulnerabilidades, dados de teste e o tamanho do projeto; apresentar um relatório com estimativas de tempo.

**Resultado:** Relatório com a estrutura atual, as funcionalidades existentes, os problemas encontrados e um plano de 8 etapas (cerca de 15 a 20 horas). Principais problemas identificados:
- `finalizar_compra.php` não existe (o botão do carrinho dá erro 404);
- não existe registo de encomendas nem abate de stock;
- a exportação para PDF está acessível sem sessão iniciada;
- alguns formulários não têm proteção CSRF;
- a edição de produtos pode deixar imagens órfãs em `uploads/`;
- o SQL contém produtos de teste e dados pessoais reais;
- vários ficheiros têm uma linha em branco antes de `<?php`.

**Decisão:** Não fazer alterações sem autorização.

## 3. Decisões do projeto – 12/12/2026

**Prompt (resumo):** Resposta às questões levantadas pela IA.

**Decisões:**
- O alerta de stock baixo mantém-se em ≤ 5 unidades.
- Cada produto terá uma imagem otimizada, mantendo o projeto leve.
- A pasta `vendor/` fica fora do GitHub e do ZIP do Moodle; as dependências instalam-se com o Composer.

## 4. Correção: pasta analisada errada – 12/12/2026

**Prompt (resumo):** O utilizador indicou que o Git, o `.gitignore` e o `README.md` já existiam e pediu para confirmar a pasta analisada.

**Erro da IA:** A análise foi feita em `C:\xampp\htdocs\Projeto_Loja_Informatica`, uma cópia sem Git, e não em `C:\xampp\htdocs\loja`, onde está o repositório ligado ao GitHub.

**Verificação:** O código PHP das duas pastas é idêntico (comparação ficheiro a ficheiro). O repositório tinha 2 commits e estava sincronizado com `origin/main`.

**Correção ao relatório:** O link de recuperação da palavra-passe (`http://localhost/loja/...`) está correto quando a loja corre a partir de `C:\xampp\htdocs\loja`; só falhava na cópia.

**Decisão:** Trabalhar apenas em `C:\xampp\htdocs\loja`. A pasta `Projeto_Loja_Informatica` fica como cópia de segurança, sem alterações.

## 5. Etapa 0 – Documentação e configuração do repositório – 12/12/2026

**Prompt (resumo):** Preparar o `.gitignore`, o `README.md`, o `AI-LOG.md` e a pasta `Base_de_dados` com `.gitkeep`, sem alterar código PHP, base de dados ou imagens, sem copiar o SQL antigo, sem commit nem push automáticos e pedindo autorização antes de cada escrita.

**Resultado:**
- `.gitignore` alargado (logs, temporários, editores, ficheiros do sistema e ZIP de entrega), mantendo a exclusão de `/vendor/`.
- `README.md` reescrito com o estado real das funcionalidades, a instalação no XAMPP, a configuração da base de dados (porta 3307) e do email.
- `AI-LOG.md` criado.
- Pasta `Base_de_dados/` criada com `.gitkeep`.

**Notas:** O SQL antigo não foi copiado porque contém dados de teste e dados pessoais; o novo script SQL será criado na Etapa 2. A imagem de teste em `uploads/` mantém-se até à Etapa 2.

**Commit:** `9189a9a` – `chore: atualiza .gitignore e README, cria AI-LOG e pasta Base_de_dados`.

## 6. Etapa 1 – Correções de segurança e estabilidade – 12/12/2026

**Prompt (resumo):** Rever os ficheiros PHP de `C:\xampp\htdocs\loja`, planear e aplicar as correções prioritárias da Etapa 1 (URL base configurada e validada na recuperação de palavra-passe sem depender de `HTTP_HOST`, redirecionamento de clientes autenticados no registo, proteção de `exporta_produtos_pdf.php`, proteção CSRF em todos os formulários POST e em `logout.php` convertido para POST, prevenção de imagens órfãs na edição/criação, remoção de linhas em branco antes de `<?php` e tratamento de erros em `ligaBD.php`), sem alterar a base de dados, imagens nem dependências.

**Correções durante o planeamento:**
- Contagem inicial corrigida de 15 para 17 ficheiros PHP; após a inclusão de `logout.php` via POST com CSRF e respetivos formulários na navegação (`cabecalho.php`, `painel.php`, `lista_produtos.php`), o total passou para 21 ficheiros PHP alterados (mais `AI-LOG.md`).
- Substituída a proposta inicial de construir o link de recuperação via `HTTP_HOST` por uma função `obter_url_base()` com URL base configurada e validada (`http://localhost/loja`, com suporte opcional a `config_local.php`), evitando manipulação do cabeçalho `Host`.

**Resultado:**
- **Grupo A:** Removidas linhas em branco iniciais (e tags `?>` finais desnecessárias) em `sessao.php`, `apagar_produto.php`, `eliminar_produto.php`, `upload.php`, `email.php` e `exporta_produtos_pdf.php`; adicionado tratamento `try/catch` (HTTP `503`) em `ligaBD.php`, verificação `is_file()` em `email.php` e proteção de administrador (`sessao.php`) em `exporta_produtos_pdf.php`.
- **Grupo B:** Criada `obter_url_base()` em `funcoes.php` e aplicada em `recuperar.php`; corrigido o redirecionamento de clientes autenticados em `registo.php`; adicionado CSRF em `login.php`, `registo.php`, `recuperar.php`, `reset_password.php` (com `session_start()`) e `logout.php` (POST + CSRF, atualizado em `cabecalho.php`, `painel.php` e `lista_produtos.php`).
- **Grupo C:** Removidas as linhas em branco restantes (`carrinho.php`, `carrinho_acao.php`, `editar_produto.php`); adicionado CSRF em `produto.php`, `carrinho.php`, `carrinho_acao.php`, `adicionar_produto.php` e `editar_produto.php`; bloqueado o upload de nova imagem em `editar_produto.php` quando existem erros de validação e garantida a limpeza de imagem em falhas de `INSERT`/`UPDATE`.

**Testes realizados:**
- **Verificações técnicas iniciais (12/12/2026):** `php -l` sem erros em todos os 24 ficheiros PHP; verificação de início/fim confirmou ausência de BOM, ausência de linhas em branco antes de `<?php` (exceto o parcial HTML `rodape.php`) e ausência de `?>` final em ficheiros só PHP; `obter_url_base()` devolveu `http://localhost/loja`; `GET exporta_produtos_pdf.php` sem sessão devolveu `302 -> login.php`; `GET logout.php` e `GET carrinho_acao.php` devolveram `405`; pedidos `POST` com CSRF inválido a `logout.php`, `login.php`, `registo.php`, `recuperar.php` e `carrinho_acao.php` devolveram `400`.
- **1.ª fase de testes funcionais (12/12/2026, apenas leitura / sessões HTTP, sem alterar BD):**
  - Carrinho em sessão HTTP com CSRF válido (`produto.php?id=1` -> `carrinho_acao.php`): adicionar (`302`), atualizar quantidade de 1 para 2 (`302`), remover (`302`, carrinho vazio) e esvaziar (`302`).
  - Paginação de `catalogo.php`: páginas 1 (8 cartões), 2 (8 cartões), 3 (7 cartões) e 999 (ajustada automaticamente para página 3), todas com `HTTP 200`.
  - Proteção de sessão no logout: com sessão HTTP ativa (item no carrinho), `GET logout.php` (`405`) e `POST logout.php` com CSRF inválido (`400`) preservaram a sessão ativa.
  - Tratamento de erro de `ligaBD.php` (teste isolado em memória com porta simulada `3399`, sem parar o MySQL nem alterar ficheiros): devolveu `HTTP 503`, mensagem segura sem *stack trace* e registou o erro técnico via `error_log()`.
- **2.ª fase de testes funcionais (12/12/2026, com 1 conta temporária de cliente):**
  - Criada exclusivamente 1 conta temporária através de `registo.php`: `id = 7`, `username = teste_etapa1_cli`, `email = teste.etapa1.cliente@exemplo.local`, `permit = 0`.
  - Registo com CSRF válido (`HTTP 200`, email enviado pelo Mailtrap configurado no XAMPP). Cenário sem `mailtrap.php` validado em memória: `enviarEmail()` devolveu `false` com registo em `error_log()` e sem erro fatal.
  - Login com password incorreta (`HTTP 200`, mensagem de erro) e correta (`HTTP 303 -> catalogo.php`).
  - Cliente autenticado: `GET registo.php` e `GET login.php` redirecionaram `302 -> catalogo.php` (sem erro 403); `GET painel.php` e `GET exporta_produtos_pdf.php` devolveram `HTTP 403`.
  - Logout autenticado: `GET` (`405`) e `POST` com CSRF inválido (`400`) mantiveram a sessão ativa; `POST` com CSRF válido (`303 -> login.php?saiu=1`) terminou a sessão (`GET registo.php` voltou a `HTTP 200`).
  - Recuperação e redefinição de password: `POST recuperar.php` gravou hash SHA-256 (64 caracteres) e `token_expira` (+1 hora) na conta `id = 7`. Para testar `reset_password.php` sem aceder à caixa do Mailtrap, foi gravado um hash SHA-256 conhecido apenas na conta `id = 7`: `POST` com CSRF inválido devolveu `400` preservando o token; `POST` com CSRF válido alterou a password, limpou `token_recuperacao` e `token_expira` (`NULL`), invalidou a reutilização do link e confirmou login apenas com a nova password.
  - Eliminação da conta temporária: mediante autorização específica e verificação exata dos campos (`id = 7`, `username = teste_etapa1_cli`, `email = teste.etapa1.cliente@exemplo.local`, `permit = 0`), foi eliminada exatamente 1 linha da tabela `utilizador` (total reposto para 6 utilizadores).
- **3.ª fase – Testes manuais de administrador no browser (Opção B, 12–13/12/2026):**
  - O utilizador executou manualmente no browser o plano de testes com a conta `admin` (login, redirecionamentos, painel/administração, exportação PDF, CRUD/upload/imagens órfãs e logout no painel) e confirmou a conclusão dos testes funcionais da Etapa 1.
- **Auditoria final da Etapa 1 (13/12/2026, só de leitura):**
  - Confirmados 24/24 ficheiros PHP sem erros (`php -l`), zero BOM e zero linhas em branco antes de `<?php`.
  - Confirmada ausência de passwords, tokens, emails pessoais ou credenciais reais nos ficheiros do repositório e ausência de ficheiros `.sql` no working tree e no histórico Git.
  - Confirmado funcionamento com PHP 8.5.12 e MariaDB 10.11.16 (`GET catalogo.php` -> `HTTP 200`) e tamanho do projeto sem `vendor/` nem `.git/` em `722,42 KB` (`0,705 MB`).
  - Identificado o ficheiro *untracked* `uploads/e803a6ed805fdedbe30b84d8cb9b4e09.jpg` (`5 307 bytes`, criado em 13/12/2026 às 11:43:57 durante os testes manuais e associado ao produto `id = 9`), mantido localmente sem ser incluído no commit da Etapa 1.

**Commit:** `e650410` – `fix: corrige seguranca CSRF, logout POST, PDF, headers, BD e imagens orfas`.

## 7. Preparação da entrega final (SQL limpo e documentação) – 13/12/2026

**Prompt (resumo):** Verificar requisitos de entrega no Moodle, preparar um ficheiro SQL limpo em `Base_de_dados/loja_informatica.sql` compatível com o código atual (sem copiar dados pessoais ou utilizadores da BD local e sem inventar palavras-passe), testar a importação numa BD temporária e finalizar `README.md` e `AI-LOG.md`.

**Resultado:**
- Criado `Base_de_dados/loja_informatica.sql` com a criação da base de dados `loja_informatica`, tabelas `produto` e `utilizador` (índices e restrições `CHECK`/`UNIQUE`), 10 produtos fictícios iniciais e procedimento seguro em comentários para criar conta via `registo.php` e promovê-la a administrador via `UPDATE`.
- Testada a importação e compatibilidade completa numa base de dados temporária (`loja_informatica_teste_tmp`), eliminada no fim mantendo intacta a base de dados original.
- Atualizado `README.md` com o estado real da entrega, instruções completas de XAMPP/DBeaver/porta `3307`, criação segura de administrador e lista clara do que ainda não está implementado.
- Acrescentada a reflexão final em `AI-LOG.md`.

**Commit:** `9d6c3d3` – `docs: finaliza documentacao e adiciona SQL de instalacao limpa`.

## 8. Chatbox com IA, redesign visual, botão Home e correções – 15/12/2026

**Prompt (resumo):** Criar uma cópia independente em `C:\xampp\htdocs\loja_chatbot` preservando o projeto original (`C:\xampp\htdocs\loja`) e o ZIP da entrega anterior; implementar um Chatbox flutuante com IA (chave protegida no servidor, consulta segura apenas de leitura à tabela `produto`, sem SQL do utilizador, histórico na sessão e resposta em PT-PT); modernizar o design global e o Chatbox; adicionar o botão **Home** com ícone na barra superior; investigar e corrigir problemas detetados nas capturas de ecrã (catálogo sem formatação CSS por cache e fotografia de maçã em `produto.php?id=32`).

**Resultado:**
- **Chatbox com IA (commit `61c2d49`):** criados `chatbot_api.php` (POST JSON com validação CSRF, limite de 20 pedidos/minuto, consultas SQL fixas parametrizadas na tabela `produto`, histórico em `$_SESSION['chatbot_historico']`, integração PHP `cURL` para OpenAI/Groq/Gemini a partir de `C:/xampp/privado/ia_config.php` ou `config_local.php`, e modo de reserva sobre a BD real sem chave API), `chatbot_widget.php`, `chatbot.css`, `chatbot.js` e `ia_config.example.php`; integrado em `catalogo.php`, `produto.php` e `carrinho.php`.
- **Redesign visual e botão Home (commit `dd31fdc`):** reescrito `estilo.css` com design system unificado (substituindo estilos inline antigos em catálogo, produto, carrinho, painel, administração e formulários); adicionado o botão **Home** com ícone SVG de casa em `cabecalho.php`; redesenhado o Chatbox (ícones SVG, avatar de assistente, indicador animado, cartões de produtos recomendados e adaptação mobile); adicionada `imagem_produto_url()` em `funcoes.php`.
- **Correções após validação visual (commit `368b643`):**
  - **Causa do catálogo sem formatação:** cache do navegador no `estilo.css` antigo (sem query string de versão). Corrigido com `asset_url()` (`?v=filemtime(...)`) em todas as páginas e no widget do chatbox.
  - **Causa da maçã em `produto.php?id=32`:** na base de dados local original existe o registo de teste `id = 32` (`Maça`, `fruta`) associado a `uploads/40f10d462fb1ebee018d417dea29aa6a.jpg`, e o `id = 9` apontava para um ficheiro inexistente em `loja_chatbot/uploads/`. Sem alterar a BD original nem apagar ficheiros, `imagem_produto_url()` passou a ignorar a imagem de teste da maçã e foi criada `placeholder_categoria_svg()` em `funcoes.php` com ícones vetoriais profissionais por categoria de informática.

**Testes realizados:**
- `php -l` sem erros em todos os 27 ficheiros PHP de `C:\xampp\htdocs\loja_chatbot`.
- Testes HTTP em `http://localhost/loja_chatbot/`: `catalogo.php` (páginas 1, 2 e 3), `produto.php` (`id=1`, `9`, `12`, `15`, `32`), `carrinho.php`, `login.php`, `registo.php`, `recuperar.php`, `estilo.css`, `chatbot.css` e `chatbot.js` -> todos `HTTP 200` sem erros PHP; confirmado `estilo.css?v=...`, botão `Home`, widget `#chatbot-root`, ausência da imagem da maçã (`maca=NAO`) e ausência de imagem partida no produto `#9`.
- Testes de segurança e funcionamento do Chatbox (`chatbot_api.php`): `GET` devolveu `405`; `POST` com CSRF inválido devolveu `403`; perguntas reais (portáteis, monitores, finalização de compras) responderam em PT-PT com dados reais da BD em modo de reserva (`modo=local_bd`) sem inventar encomendas; tentativa SQL (`DROP TABLE produto; ...`) ignorada sem afetar a BD; histórico (`6` mensagens) e limpeza (`0` mensagens) validados.
- Validação visual concluída pelo utilizador no navegador antes do commit `368b643`.

**Commit:** `368b643` – `fix: corrige estilos do catalogo e imagens dos produtos` (seguido pela atualização final de documentação e criação do ZIP `Loja_Informatica_PHP_Chatbot.zip`).

---

## Reflexão final

O apoio da Inteligência Artificial foi muito útil para analisar rapidamente todos os ficheiros PHP, detetar falhas de segurança que podiam passar despercebidas (como formulários sem CSRF, a exportação PDF aberta sem autenticação, linhas em branco antes de `<?php` e imagens órfãs na edição) e organizar o trabalho em etapas pequenas e testáveis.
No entanto, ficou claro que não se pode aceitar as respostas da IA sem verificação: foi necessário corrigir o caminho do projeto quando a IA analisou inicialmente uma cópia sem Git em vez do repositório real em `C:\xampp\htdocs\loja`, rever a contagem de ficheiros da Etapa 1 e recusar a construção do link de recuperação a partir de `HTTP_HOST`, optando por uma URL base configurada e validada.
Também foi importante impor regras claras de controlo, como proteger igualmente o `logout.php` com POST e CSRF, testar funcionalidade a funcionalidade (incluindo os testes manuais no browser com a conta `admin`), confirmar a eliminação exclusiva da conta temporária de teste e impedir a inclusão de dados pessoais ou imagens de teste no repositório.
Em suma, a IA acelerou o diagnóstico, a implementação e a documentação, mas a revisão crítica dos `git diff`, a validação prática em XAMPP/MariaDB e as decisões técnicas humanas foram indispensáveis para garantir um projeto simples, seguro e coerente.
