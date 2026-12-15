(() => {
    const root = document.getElementById('chatbot-root');
    if (!root) return;

    const csrfToken = root.dataset.csrf || '';
    const toggleBtn = document.getElementById('chatbot-toggle');
    const panel = document.getElementById('chatbot-panel');
    const closeBtn = document.getElementById('chatbot-close');
    const clearBtn = document.getElementById('chatbot-clear');
    const messagesEl = document.getElementById('chatbot-messages');
    const typingEl = document.getElementById('chatbot-typing');
    const formEl = document.getElementById('chatbot-form');
    const inputEl = document.getElementById('chatbot-input');
    const sendBtn = document.getElementById('chatbot-send');
    const statusEl = document.getElementById('chatbot-status');

    let historicoCarregado = false;
    let aEnviar = false;

    const MENSAGEM_BOAS_VINDAS =
        'Olá! Sou o assistente virtual da Loja de Informática.\nPosso ajudar-te a procurar produtos, comparar opções e verificar preços, marcas, categorias e stock disponível. O que procuras hoje?';

    function scrollFim() {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function criarMiniAvatar() {
        const avatar = document.createElement('div');
        avatar.className = 'chatbot-mini-avatar';
        avatar.setAttribute('aria-hidden', 'true');
        avatar.innerHTML =
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' +
            '<path d="M12 3l1.8 4.2L18 9l-4.2 1.8L12 15l-1.8-4.2L6 9l4.2-1.8L12 3z"></path>' +
            '</svg>';
        return avatar;
    }

    function renderizarTextoFormatado(container, texto) {
        const linhas = String(texto || '').split(/\r?\n/);
        let listaAtual = null;

        linhas.forEach((linhaRaw) => {
            const linha = linhaRaw.trim();
            if (linha === '') {
                listaAtual = null;
                return;
            }

            // Notas informativas entre parênteses (ex.: modo reserva BD)
            if (linha.startsWith('(Nota:') && linha.endsWith(')')) {
                listaAtual = null;
                const nota = document.createElement('div');
                nota.className = 'chatbot-msg-note';
                nota.textContent = linha.slice(1, -1);
                container.appendChild(nota);
                return;
            }

            // Itens de lista (• ou -)
            if (/^[•\-*]\s+/.test(linha)) {
                if (!listaAtual) {
                    listaAtual = document.createElement('ul');
                    listaAtual.className = 'chatbot-msg-list';
                    container.appendChild(listaAtual);
                }
                const li = document.createElement('li');
                li.textContent = linha.replace(/^[•\-*]\s+/, '');
                listaAtual.appendChild(li);
                return;
            }

            listaAtual = null;
            const p = document.createElement('p');
            p.className = 'chatbot-msg-p';
            p.textContent = linha;
            container.appendChild(p);
        });
    }

    function adicionarMensagem(role, texto, produtos = [], erro = false) {
        const isUser = role === 'user';

        const row = document.createElement('div');
        row.className = 'chatbot-row ' + (isUser ? 'chatbot-row-user' : 'chatbot-row-bot');

        if (!isUser) {
            row.appendChild(criarMiniAvatar());
        }

        const col = document.createElement('div');
        col.className = 'chatbot-bubble-col';

        const sender = document.createElement('span');
        sender.className = 'chatbot-sender';
        sender.textContent = isUser ? 'Tu' : 'Assistente IA';
        col.appendChild(sender);

        const bubble = document.createElement('div');
        bubble.className = 'chatbot-msg ' + (erro ? 'chatbot-msg-error' : (isUser ? 'chatbot-msg-user' : 'chatbot-msg-bot'));

        if (isUser) {
            const p = document.createElement('p');
            p.className = 'chatbot-msg-p';
            p.textContent = texto;
            bubble.appendChild(p);
        } else {
            renderizarTextoFormatado(bubble, texto);
        }

        if (!isUser && Array.isArray(produtos) && produtos.length > 0) {
            const lista = document.createElement('div');
            lista.className = 'chatbot-products';

            const titulo = document.createElement('span');
            titulo.className = 'chatbot-products-title';
            titulo.textContent = 'Produtos recomendados';
            lista.appendChild(titulo);

            let count = 0;
            produtos.forEach((prod) => {
                const id = Number.parseInt(prod.id, 10);
                if (!Number.isInteger(id) || id < 1) return;
                count++;

                const a = document.createElement('a');
                a.className = 'chatbot-product-link';
                a.href = 'produto.php?id=' + encodeURIComponent(String(id));

                const info = document.createElement('div');
                info.className = 'chatbot-product-info';

                const nomeSpan = document.createElement('span');
                nomeSpan.className = 'chatbot-product-name';
                nomeSpan.textContent = String(prod.nome || 'Ver produto');

                const sub = document.createElement('span');
                sub.className = 'chatbot-product-sub';

                const precoSpan = document.createElement('span');
                precoSpan.className = 'chatbot-product-price';
                precoSpan.textContent = prod.preco ? String(prod.preco) : '';

                const stockNum = Number(prod.stock);
                const stockSpan = document.createElement('span');
                if (stockNum === 0) {
                    stockSpan.className = 'chatbot-product-stock esgotado';
                    stockSpan.textContent = 'Esgotado';
                } else if (stockNum <= 5) {
                    stockSpan.className = 'chatbot-product-stock baixo';
                    stockSpan.textContent = stockNum + ' un.';
                } else {
                    stockSpan.className = 'chatbot-product-stock';
                    stockSpan.textContent = 'Em stock';
                }

                sub.appendChild(precoSpan);
                sub.appendChild(stockSpan);
                info.appendChild(nomeSpan);
                info.appendChild(sub);

                const arrow = document.createElement('span');
                arrow.className = 'chatbot-product-arrow';
                arrow.setAttribute('aria-hidden', 'true');
                arrow.textContent = '→';

                a.appendChild(info);
                a.appendChild(arrow);
                lista.appendChild(a);
            });

            if (count > 0) {
                bubble.appendChild(lista);
            }
        }

        col.appendChild(bubble);
        row.appendChild(col);
        messagesEl.appendChild(row);
        scrollFim();
    }

    function renderBoasVindas() {
        messagesEl.innerHTML = '';
        adicionarMensagem('assistant', MENSAGEM_BOAS_VINDAS);
    }

    async function chamarApi(payload) {
        const res = await fetch('chatbot_api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify({ csrf_token: csrfToken, ...payload }),
        });
        const data = await res.json().catch(() => null);
        if (!res.ok || !data || !data.ok) {
            throw new Error((data && data.erro) ? data.erro : 'Não foi possível obter resposta.');
        }
        return data;
    }

    async function carregarHistorico() {
        if (historicoCarregado) return;
        historicoCarregado = true;
        try {
            const data = await chamarApi({ acao: 'historico' });
            if (statusEl) {
                statusEl.textContent = data.ia_ativa
                    ? 'Online · IA ativa (PT)'
                    : 'Online · Catálogo em tempo real';
            }
            messagesEl.innerHTML = '';
            if (Array.isArray(data.historico) && data.historico.length > 0) {
                data.historico.forEach((item) => {
                    adicionarMensagem(item.role, item.content, item.produtos || []);
                });
            } else {
                renderBoasVindas();
            }
        } catch (err) {
            renderBoasVindas();
        }
    }

    function abrirPainel() {
        panel.hidden = false;
        toggleBtn.setAttribute('aria-expanded', 'true');
        toggleBtn.setAttribute('aria-label', 'Fechar assistente virtual');
        carregarHistorico();
        setTimeout(() => inputEl.focus(), 60);
    }

    function fecharPainel() {
        panel.hidden = true;
        toggleBtn.setAttribute('aria-expanded', 'false');
        toggleBtn.setAttribute('aria-label', 'Abrir assistente virtual');
    }

    toggleBtn.addEventListener('click', () => {
        if (panel.hidden) {
            abrirPainel();
        } else {
            fecharPainel();
        }
    });

    closeBtn.addEventListener('click', fecharPainel);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.hidden) {
            fecharPainel();
        }
    });

    clearBtn.addEventListener('click', async () => {
        if (aEnviar) return;
        try {
            await chamarApi({ acao: 'limpar' });
            renderBoasVindas();
        } catch (err) {
            adicionarMensagem('assistant', err.message, [], true);
        }
    });

    formEl.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (aEnviar) return;

        const texto = inputEl.value.trim();
        if (!texto) return;

        aEnviar = true;
        inputEl.value = '';
        inputEl.disabled = true;
        sendBtn.disabled = true;
        typingEl.hidden = false;
        scrollFim();

        adicionarMensagem('user', texto);

        try {
            const data = await chamarApi({ acao: 'enviar', mensagem: texto });
            if (statusEl) {
                statusEl.textContent = data.modo === 'ia_api'
                    ? 'Online · IA ativa (PT)'
                    : 'Online · Catálogo em tempo real';
            }
            adicionarMensagem('assistant', data.resposta, data.produtos || []);
        } catch (err) {
            adicionarMensagem('assistant', err.message, [], true);
        } finally {
            aEnviar = false;
            typingEl.hidden = true;
            inputEl.disabled = false;
            sendBtn.disabled = false;
            inputEl.focus();
        }
    });
})();
