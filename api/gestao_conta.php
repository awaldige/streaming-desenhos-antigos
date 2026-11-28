<?php

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store, no-cache, must-revalidate");

require_once __DIR__ . "/sessao.php";

function responder($sucesso, $erro = null, $dados = [], $status = null) {
    http_response_code($status ?? ($sucesso ? 200 : 400));

    echo json_encode(
        array_merge(
            ["sucesso" => $sucesso],
            $erro !== null ? ["erro" => $erro] : [],
            $dados
        ),
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(false, "Método não permitido.", [], 405);
}

if (!isset($_SESSION["usuario_id"], $_SESSION["usuario_login"])) {
    responder(false, "Sessão expirada. Entre novamente.", [], 401);
}

exigirCsrf();

require_once __DIR__ . "/conexao.php";

$idUser = (int) $_SESSION["usuario_id"];
$acao = $_POST["acao"] ?? "";

try {
    if ($acao === "editar") {
        $nome = trim($_POST["nome"] ?? "");
        $senha = $_POST["senha"] ?? "";

        if ($nome === "" || mb_strlen($nome) > 100) {
            responder(false, "Informe um nome válido, com até 100 caracteres.");
        }

        if ($senha !== "" && strlen($senha) < 8) {
            responder(false, "A nova senha deve ter pelo menos 8 caracteres.");
        }

        if ($senha !== "") {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "UPDATE usuarios SET nome = ?, senha = ? WHERE id_usuario = ?"
            );
            $stmt->bind_param("ssi", $nome, $senhaHash, $idUser);
        } else {
            $stmt = $conn->prepare(
                "UPDATE usuarios SET nome = ? WHERE id_usuario = ?"
            );
            $stmt->bind_param("si", $nome, $idUser);
        }

        $stmt->execute();
        $stmt->close();

        $_SESSION["usuario_nome"] = $nome;

        responder(true, null, ["nome" => $nome]);

    } elseif ($acao === "excluir") {
        $confirmacao = trim($_POST["confirmacao_login"] ?? "");

        if (
            $confirmacao === "" ||
            !hash_equals((string) $_SESSION["usuario_login"], $confirmacao)
        ) {
            responder(false, "Login de confirmação incorreto.");
        }

        $stmt = $conn->prepare(
            "DELETE FROM usuarios WHERE id_usuario = ?"
        );
        $stmt->bind_param("i", $idUser);
        $stmt->execute();

        $excluidos = $stmt->affected_rows;
        $stmt->close();

        if ($excluidos !== 1) {
            responder(false, "Não foi possível localizar a conta para exclusão.");
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                [
                    "expires" => time() - 42000,
                    "path" => $params["path"],
                    "domain" => $params["domain"],
                    "secure" => $params["secure"],
                    "httponly" => $params["httponly"],
                    "samesite" => $params["samesite"] ?? "Lax"
                ]
            );
        }

        session_destroy();

        responder(true);

    } else {
        responder(false, "Ação inválida.");
    }

} catch (Throwable $erro) {
    error_log("Erro na gestão da conta: " . $erro->getMessage());
    responder(false, "Não foi possível concluir a operação.", [], 500);
}
