<?php

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/conexao.php";

try {
    $sql = "
        SELECT
            id_desenho,
            nome,
            ano_lancamento,
            descricao,
            imagem,
            video_url
        FROM desenhos
        ORDER BY id_desenho DESC
    ";

    $resultado = $conn->query($sql);

    $dados = [];

    while ($row = $resultado->fetch_assoc()) {
        $dados[] = [
            "id_desenho" => $row["id_desenho"],
            "nome" => $row["nome"],
            "ano_lancamento" => $row["ano_lancamento"],
            "descricao" => $row["descricao"] ?? "",
            "imagem" => $row["imagem"] ?? null,
            "video_url" => $row["video_url"] ?? ""
        ];
    }

    echo json_encode(
        $dados,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

} catch (Throwable $e) {
    error_log("Erro ao carregar desenhos: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "erro" => "Não foi possível carregar os desenhos."
    ]);
}
