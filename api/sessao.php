<?php

/**
 * Inicialização centralizada de sessões.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

/**
 * Obtém ou cria o token CSRF da sessão.
 */
function obterTokenCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Valida o token CSRF enviado na requisição.
 */
function exigirCsrf(): void
{
    $tokenSessao = $_SESSION['csrf_token'] ?? '';
    $tokenRecebido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        !is_string($tokenSessao)
        || !is_string($tokenRecebido)
        || $tokenSessao === ''
        || $tokenRecebido === ''
        || !hash_equals($tokenSessao, $tokenRecebido)
    ) {
        http_response_code(403);

        echo json_encode([
            'sucesso' => false,
            'erro' => 'Token de segurança inválido. Atualize a página e tente novamente.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}

/**
 * Exige usuário autenticado.
 */
function exigirLogin(): void
{
    if (empty($_SESSION['usuario_id'])) {
        http_response_code(401);

        echo json_encode([
            'sucesso' => false,
            'erro' => 'Autenticação necessária.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}

/**
 * Exige usuário administrador.
 */
function exigirAdmin(): void
{
    exigirLogin();

    if (($_SESSION['usuario_nivel'] ?? '') !== 'admin') {
        http_response_code(403);

        echo json_encode([
            'sucesso' => false,
            'erro' => 'Acesso restrito ao administrador.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}
