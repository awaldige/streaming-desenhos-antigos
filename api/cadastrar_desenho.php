<?php

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store, no-cache, must-revalidate");

require_once __DIR__ . "/sessao.php";
require_once __DIR__ . "/conexao.php";

function responder(int $status, array $dados): void
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    responder(405, [
        "sucesso" => false,
        "erro" => "Método não permitido."
    ]);
}

exigirAdmin();
exigirCsrf();

$nome = trim($_POST["nome"] ?? "");
$ano = filter_var($_POST["ano"] ?? null, FILTER_VALIDATE_INT);
$descricao = trim($_POST["descricao"] ?? "");
$videoUrl = trim($_POST["video_url"] ?? "");

if ($nome === "" || mb_strlen($nome) > 255) {
    responder(400, [
        "sucesso" => false,
        "erro" => "Informe um título válido."
    ]);
}

$anoAtual = (int) date("Y");

if ($ano === false || $ano < 1900 || $ano > $anoAtual) {
    responder(400, [
        "sucesso" => false,
        "erro" => "Informe um ano de lançamento válido."
    ]);
}

if ($descricao === "") {
    responder(400, [
        "sucesso" => false,
        "erro" => "Informe a descrição do desenho."
    ]);
}

if ($videoUrl !== "" && !filter_var($videoUrl, FILTER_VALIDATE_URL)) {
    responder(400, [
        "sucesso" => false,
        "erro" => "Informe uma URL de vídeo válida."
    ]);
}

$imagemUrl = null;

try {
    if (isset($_FILES["imagem"]) &&
        $_FILES["imagem"]["error"] !== UPLOAD_ERR_NO_FILE) {

        $arquivo = $_FILES["imagem"];

        if ($arquivo["error"] !== UPLOAD_ERR_OK) {
            responder(400, [
                "sucesso" => false,
                "erro" => "Não foi possível receber a imagem."
            ]);
        }

        if ($arquivo["size"] > 5 * 1024 * 1024) {
            responder(400, [
                "sucesso" => false,
                "erro" => "A imagem deve ter no máximo 5 MB."
            ]);
        }

        if (!is_uploaded_file($arquivo["tmp_name"])) {
            responder(400, [
                "sucesso" => false,
                "erro" => "Arquivo de imagem inválido."
            ]);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($arquivo["tmp_name"]);

        $tiposPermitidos = [
            "image/jpeg",
            "image/png",
            "image/webp",
            "image/gif"
        ];

        if (!in_array($mime, $tiposPermitidos, true)) {
            responder(400, [
                "sucesso" => false,
                "erro" => "Formato de imagem não permitido."
            ]);
        }

        $cloudName = "dkpy0ps8t";
        $uploadPreset = "streaming-desenhos-antigos";

        $ch = curl_init(
            "https://api.cloudinary.com/v1_1/" .
            $cloudName . "/image/upload"
        );

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                "file" => new CURLFile(
                    $arquivo["tmp_name"],
                    $mime,
                    basename($arquivo["name"])
                ),
                "upload_preset" => $uploadPreset
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $resposta = curl_exec($ch);
        $statusCloudinary = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $erroCurl = curl_errno($ch);

        curl_close($ch);

        if ($erroCurl !== 0 || $statusCloudinary < 200 ||
            $statusCloudinary >= 300) {
            error_log("Falha no upload do Cloudinary.");
            responder(502, [
                "sucesso" => false,
                "erro" => "Não foi possível enviar a imagem."
            ]);
        }

        $dadosCloudinary = json_decode($resposta, true);

        if (empty($dadosCloudinary["secure_url"])) {
            responder(502, [
                "sucesso" => false,
                "erro" => "O serviço de imagens não retornou uma URL válida."
            ]);
        }

        $imagemUrl = $dadosCloudinary["secure_url"];
    }

    $stmt = $conn->prepare(
        "INSERT INTO desenhos
        (nome, ano_lancamento, descricao, imagem, video_url)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sisss",
        $nome,
        $ano,
        $descricao,
        $imagemUrl,
        $videoUrl
    );

    $stmt->execute();
    $stmt->close();

    responder(201, [
        "sucesso" => true,
        "mensagem" => "Desenho cadastrado com sucesso."
    ]);

} catch (Throwable $e) {
    error_log("Erro ao cadastrar desenho: " . $e->getMessage());

    responder(500, [
        "sucesso" => false,
        "erro" => "Não foi possível cadastrar o desenho."
    ]);

} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}
