<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/sessao.php';

function responder(int $status, array $dados): never
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, ['sucesso' => false, 'erro' => 'Método não permitido.']);
}

exigirAdmin();
exigirCsrf();

require_once __DIR__ . '/conexao.php';

try {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        responder(400, ['sucesso' => false, 'erro' => 'ID inválido.']);
    }

    $stmt = $conn->prepare('DELETE FROM desenhos WHERE id_desenho = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();

    $excluido = $stmt->affected_rows;
    $stmt->close();

    if ($excluido === 0) {
        responder(404, ['sucesso' => false, 'erro' => 'Desenho não encontrado.']);
    }

    responder(200, ['sucesso' => true, 'mensagem' => 'Desenho excluído com sucesso.']);

} catch (Throwable $e) {
    error_log('Erro ao excluir desenho: ' . $e->getMessage());
    responder(500, ['sucesso' => false, 'erro' => 'Não foi possível excluir o desenho.']);
} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}
