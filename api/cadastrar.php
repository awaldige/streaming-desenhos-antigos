<?php

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store, no-cache, must-revalidate");

require_once __DIR__ . "/sessao.php";

function responder($sucesso, $erro = null, $status = null)
{
    http_response_code($status ?? ($sucesso ? 200 : 400));

    $resposta = ["sucesso" => $sucesso];

    if ($erro !== null) {
        $resposta[$sucesso ? "mensagem" : "erro"] = $erro;
    }

    echo json_encode($resposta, JSON_UNESCAPED_UNICODE);
    exit;
}

function tamanhoTexto($texto)
{
    if (function_exists("mb_strlen")) {
        return mb_strlen($texto, "UTF-8");
    }

    $resultado = preg_match_all("/./us", $texto, $correspondencias);

    return $resultado === false ? PHP_INT_MAX : $resultado;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(false, "Método não permitido.", 405);
}

exigirCsrf();

try {
    require_once __DIR__ . "/conexao.php";

    $nome = trim($_POST["nome"] ?? "");
    $login = trim($_POST["login"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($nome === "" || $login === "" || $senha === "") {
        responder(false, "Preencha todos os campos.");
    }

    if (tamanhoTexto($nome) > 100) {
        responder(false, "O nome deve ter no máximo 100 caracteres.");
    }

    if (tamanhoTexto($login) > 50) {
        responder(false, "O login deve ter no máximo 50 caracteres.");
    }

    if (strlen($senha) < 8) {
        responder(false, "A senha deve ter pelo menos 8 caracteres.");
    }

    if (strlen($senha) > 72) {
        responder(false, "A senha deve ter no máximo 72 bytes.");
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $nivel = "assinante";

    $stmt = $conn->prepare(
        "INSERT INTO usuarios (nome, login, senha, nivel)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $nome, $login, $senhaHash, $nivel);
    $stmt->execute();

    $stmt->close();
    $conn->close();

    responder(true, "Conta criada! Agora é só entrar.", 201);

} catch (mysqli_sql_exception $erro) {
    error_log("Erro SQL no cadastro: " . $erro->getMessage());

    if ((int) $erro->getCode() === 1062) {
        responder(false, "Este login já está em uso.");
    }

    responder(false, "Não foi possível concluir o cadastro.", 500);

} catch (Throwable $erro) {
    error_log("Erro no cadastro: " . $erro->getMessage());

    responder(false, "Não foi possível concluir o cadastro.", 500);
}