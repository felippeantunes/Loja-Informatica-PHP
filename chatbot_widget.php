<?php require_once __DIR__ . '/funcoes.php'; ?>
<link rel="stylesheet" href="<?= e(asset_url('chatbot.css')) ?>">

<div id="chatbot-root" data-csrf="<?= e(gerar_token_csrf()) ?>">
    <button
        type="button"
        id="chatbot-toggle"
        class="chatbot-fab"
        aria-label="Abrir assistente virtual"
        aria-expanded="false"
        aria-controls="chatbot-panel">
        <span class="chatbot-fab-avatar" aria-hidden="true">
            <svg class="chatbot-icon-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
            </svg>
            <svg class="chatbot-icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
            <span class="chatbot-fab-dot"></span>
        </span>
        <span class="chatbot-fab-label">Assistente IA</span>
    </button>

    <section
        id="chatbot-panel"
        class="chatbot-panel"
        aria-label="Assistente virtual da Loja de Informática"
        hidden>
        <header class="chatbot-header">
            <div class="chatbot-header-brand">
                <div class="chatbot-avatar" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3l1.8 4.2L18 9l-4.2 1.8L12 15l-1.8-4.2L6 9l4.2-1.8L12 3z"></path>
                        <path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15z"></path>
                    </svg>
                    <span class="chatbot-online-dot"></span>
                </div>
                <div class="chatbot-header-info">
                    <strong>Assistente Virtual</strong>
                    <span id="chatbot-status" class="chatbot-status">Online · Loja de Informática</span>
                </div>
            </div>

            <div class="chatbot-header-actions">
                <button type="button" id="chatbot-clear" class="chatbot-icon-btn" title="Limpar conversa" aria-label="Limpar conversa">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                        <path d="M10 11v6"></path>
                        <path d="M14 11v6"></path>
                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                    </svg>
                </button>
                <button type="button" id="chatbot-close" class="chatbot-icon-btn" title="Fechar assistente" aria-label="Fechar assistente">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </header>

        <div id="chatbot-messages" class="chatbot-messages" role="log" aria-live="polite"></div>

        <div id="chatbot-typing" class="chatbot-typing" hidden>
            <div class="chatbot-typing-bubble">
                <span class="chatbot-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                <span>A responder...</span>
            </div>
        </div>

        <form id="chatbot-form" class="chatbot-form" autocomplete="off">
            <div class="chatbot-input-wrap">
                <input
                    type="text"
                    id="chatbot-input"
                    class="chatbot-input"
                    placeholder="Pergunta sobre produtos, preços ou stock..."
                    maxlength="500"
                    required>
                <button type="submit" id="chatbot-send" class="chatbot-send" aria-label="Enviar mensagem" title="Enviar">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </div>
        </form>
    </section>
</div>

<script src="<?= e(asset_url('chatbot.js')) ?>" defer></script>
