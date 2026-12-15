<?php require_once __DIR__ . '/funcoes.php'; ?>
<link rel="stylesheet" href="chatbot.css">

<div id="chatbot-root" data-csrf="<?= e(gerar_token_csrf()) ?>">
    <button
        type="button"
        id="chatbot-toggle"
        class="chatbot-fab"
        aria-label="Abrir assistente virtual"
        aria-expanded="false"
        aria-controls="chatbot-panel">
        <span class="chatbot-fab-icon" aria-hidden="true">💬</span>
        <span class="chatbot-fab-label">Assistente IA</span>
    </button>

    <section
        id="chatbot-panel"
        class="chatbot-panel"
        aria-label="Assistente virtual da Loja de Informática"
        hidden>
        <header class="chatbot-header">
            <div class="chatbot-header-info">
                <strong>Assistente da Loja</strong>
                <span id="chatbot-status" class="chatbot-status">Online · Português (PT)</span>
            </div>
            <div class="chatbot-header-actions">
                <button type="button" id="chatbot-clear" class="chatbot-icon-btn" title="Limpar conversa" aria-label="Limpar conversa">🗑️</button>
                <button type="button" id="chatbot-close" class="chatbot-icon-btn" title="Fechar" aria-label="Fechar assistente">✕</button>
            </div>
        </header>

        <div id="chatbot-messages" class="chatbot-messages" role="log" aria-live="polite"></div>

        <div id="chatbot-typing" class="chatbot-typing" hidden>
            <span>A responder</span>
            <span class="chatbot-dots" aria-hidden="true"><i></i><i></i><i></i></span>
        </div>

        <form id="chatbot-form" class="chatbot-form" autocomplete="off">
            <input
                type="text"
                id="chatbot-input"
                class="chatbot-input"
                placeholder="Pergunta sobre produtos, preços ou stock..."
                maxlength="500"
                required>
            <button type="submit" id="chatbot-send" class="chatbot-send" aria-label="Enviar mensagem">Enviar</button>
        </form>
    </section>
</div>

<script src="chatbot.js" defer></script>
