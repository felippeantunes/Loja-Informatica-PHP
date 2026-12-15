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
        'Olá! Sou o assistente virtual da Loja de Informática. Posso ajudar-te a procurar produtos, verificar preços, marcas, categorias e stock disponível. O que procuras hoje?';

    function scrollFim() {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function adicionarMensagem(role, texto, produtos = [], erro = false) {
        const div = document.createElement('div');
        div.className = 'chatbot-msg ' + (erro ? 'chatbot-msg-error' : (role === 'user' ? 'chatbot-msg-user' : 'chatbot-msg-bot'));

        const p = document.createElement('div');
        p.textContent = texto;
        div.appendChild(p);

        if (Array.isArray(produtos) && produtos.length > 0) {
            const lista = document.createElement('div');
            lista.className = 'chatbot-products';

            produtos.forEach((prod) => {
                const id = Number.parseInt(prod.id, 10);
                if (!Number.isInteger(id) || id < 1) return;

                const a = document.createElement('a');
                a.className = 'chatbot-product-link';
                a.href = 'produto.php?id=' + encodeURIComponent(String(id));

                const nomeSpan = document.createElement('span');
                nomeSpan.textContent = String(prod.nome || 'Ver produto');

                const metaSpan = document.createElement('span');
                const semStock = Number(prod.stock) === 0;
                metaSpan.className = 'chatbot-product-meta' + (semStock ? ' esgotado-meta' : '');
                metaSpan.textContent = (prod.preco ? String(prod.preco) : '') + (semStock ? ' · Esgotado' : '');

                a.appendChild(nomeSpan);
                a.appendChild(metaSpan);
                lista.appendChild(a);
            });

            if (lista.childNodes.length > 0) {
                div.appendChild(lista);
            }
        }

        messagesEl.appendChild(div);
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
                    : 'Online · Catálogo BD (aguarda chave API)';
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
        carregarHistorico();
        setTimeout(() => inputEl.focus(), 50);
    }

    function fecharPainel() {
        panel.hidden = true;
        toggleBtn.setAttribute('aria-expanded', 'false');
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

        adicionarMensagem('user', texto);

        try {
            const data = await chamarApi({ acao: 'enviar', mensagem: texto });
            if (statusEl) {
                statusEl.textContent = data.modo === 'ia_api'
                    ? 'Online · IA ativa (PT)'
                    : 'Online · Catálogo BD (aguarda chave API)';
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
