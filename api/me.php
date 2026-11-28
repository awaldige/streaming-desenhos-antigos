<?php

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store, no-cache, must-revalidate");

require_once __DIR__ . "/sessao.php";

$csrfToken = obterTokenCsrf();

if (empty($_SESSION["usuario_id"])) {
    echo json_encode([
        "sucesso" => true,
        "autenticado" => false,
        "csrfToken" => $csrfToken
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

echo json_encode([
    "sucesso" => true,
    "autenticado" => true,
    "csrfToken" => $csrfToken,
    "usuario" => [
        "id" => (int) $_SESSION["usuario_id"],
        "nome" => $_SESSION["usuario_nome"] ?? "",
        "login" => $_SESSION["usuario_login"] ?? "",
        "isAdmin" => ($_SESSION["usuario_nivel"] ?? "") === "admin"
    ]
], JSON_UNESCAPED_UNICODE);