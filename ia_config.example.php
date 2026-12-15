<?php
/**
 * Modelo de configuração da API de Inteligência Artificial (SEM credenciais).
 *
 * Para ativar a API de IA no servidor (chave nunca exposta no navegador):
 * 1. Copie este ficheiro para: C:/xampp/privado/ia_config.php
 *    (ou para config_local.php na raiz de loja_chatbot, ignorado pelo .gitignore)
 * 2. Preencha 'api_key' com a sua chave real (ex.: OpenAI).
 *
 * Fornecedores suportados: 'openai' (predefinido), 'groq', 'gemini'.
 */
return [
    'provider' => 'openai',
    'api_key'  => '',
    'model'    => 'gpt-4o-mini',
    // Para Groq:   'provider' => 'groq',   'model' => 'openai/gpt-oss-20b' (ou modelo ativo na sua conta Groq)
    // Para Gemini: 'provider' => 'gemini', 'model' => 'gemini-2.5-flash' (ou modelo Flash ativo no Google AI Studio)
];
