<?php

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);

    echo json_encode([
        "sucesso" => false,
        "erro" => "Método não permitido."
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

require_once __DIR__ . "/sessao.php";
require_once __DIR__ . "/conexao.php";

/** @var mysqli $conn */

try {
    $login = trim($_POST["login"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($login === "" || $senha === "") {
        http_response_code(400);

        echo json_encode([
            "sucesso" => false,
            "erro" => "Preencha todos os campos."
        ]);

        exit;
    }

    $stmt = $conn->prepare(
        "SELECT id_usuario, nome, login, senha, nivel
         FROM usuarios
         WHERE login = ?
         LIMIT 1"
    );

    $stmt->bind_param("s", $login);
    $stmt->execute();

    $usuario = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$usuario) {
        http_response_code(401);

        echo json_encode([
            "sucesso" => false,
            "status" => "nao_encontrado",
            "erro" => "Usuário não encontrado."
        ]);

        exit;
    }

    $senhaArmazenada = $usuario["senha"];

    // Primeiro tenta validar uma senha protegida por hash.
    $senhaValida = password_verify($senha, $senhaArmazenada);

    // Compatibilidade temporária com senhas antigas em texto puro.
    if (!$senhaValida && hash_equals($senhaArmazenada, $senha)) {
        $novoHash = password_hash($senha, PASSWORD_DEFAULT);

        $atualizar = $conn->prepare(
            "UPDATE usuarios SET senha = ? WHERE id_usuario = ?"
        );

        $atualizar->bind_param(
            "si",
            $novoHash,
            $usuario["id_usuario"]
        );

        $executado = $atualizar->execute();

        if (!$executado || $atualizar->affected_rows !== 1) {
            $atualizar->close();
            throw new RuntimeException("Falha ao atualizar senha.");
        }

        $atualizar->close();
        $senhaValida = true;
    }

    if (!$senhaValida) {
        http_response_code(401);

        echo json_encode([
            "sucesso" => false,
            "erro" => "Senha incorreta."
        ]);

        exit;
    }

    // Renova o identificador para evitar session fixation.
    session_regenerate_id(true);

    // Gera um novo token CSRF para a sessão autenticada.
    unset($_SESSION["csrf_token"]);

    $_SESSION["usuario_id"] = (int) $usuario["id_usuario"];
    $_SESSION["usuario_login"] = $usuario["login"];
    $_SESSION["usuario_nome"] = $usuario["nome"];
    $_SESSION["usuario_nivel"] = $usuario["nivel"] ?? "assinante";

    echo json_encode([
        "sucesso" => true,
        "status" => "logado",
        "isAdmin" => ($_SESSION["usuario_nivel"] === "admin"),
        "nome" => $usuario["nome"],
        "login" => $usuario["login"],
        "csrfToken" => obterTokenCsrf()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log("Erro no login: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "erro" => "Não foi possível realizar o login."
    ], JSON_UNESCAPED_UNICODE);

} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}