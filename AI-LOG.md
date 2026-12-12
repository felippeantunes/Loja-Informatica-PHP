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

**Commit:** pendente de revisão pelo utilizador.
