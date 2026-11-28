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
    $nome = trim($_POST['nome'] ?? '');
    $anoInformado = trim($_POST['ano'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $videoUrl = trim($_POST['video_url'] ?? '');

    if (!$id || $id < 1) {
        responder(400, ['sucesso' => false, 'erro' => 'ID inválido.']);
    }

    if ($nome === '' || mb_strlen($nome) > 255) {
        responder(400, ['sucesso' => false, 'erro' => 'Informe um nome válido com até 255 caracteres.']);
    }

    $ano = null;
    if ($anoInformado !== '') {
        if (!ctype_digit($anoInformado) || (int)$anoInformado < 1900 || (int)$anoInformado > (int)date('Y')) {
            responder(400, ['sucesso' => false, 'erro' => 'Ano de lançamento inválido.']);
        }
        $ano = (int)$anoInformado;
    }

    if (mb_strlen($descricao) > 65535) {
        responder(400, ['sucesso' => false, 'erro' => 'Descrição muito longa.']);
    }

    if ($videoUrl !== '' && (!filter_var($videoUrl, FILTER_VALIDATE_URL) || mb_strlen($videoUrl) > 255)) {
        responder(400, ['sucesso' => false, 'erro' => 'URL do vídeo inválida.']);
    }

    $stmt = $conn->prepare('SELECT id_desenho FROM desenhos WHERE id_desenho = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $existe = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if (!$existe) {
        responder(404, ['sucesso' => false, 'erro' => 'Desenho não encontrado.']);
    }

    $novaImagemUrl = null;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
        $arquivo = $_FILES['imagem'];

        if ($arquivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($arquivo['tmp_name'])) {
            responder(400, ['sucesso' => false, 'erro' => 'Falha no envio da imagem.']);
        }

        if ($arquivo['size'] > 5 * 1024 * 1024) {
            responder(400, ['sucesso' => false, 'erro' => 'A imagem deve ter no máximo 5 MB.']);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($arquivo['tmp_name']);

        $tiposPermitidos = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif'
        ];

        if (!in_array($mime, $tiposPermitidos, true)) {
            responder(400, ['sucesso' => false, 'erro' => 'Formato de imagem não permitido.']);
        }

        $cloudName = 'dkpy0ps8t';
        $uploadPreset = 'streaming-desenhos-antigos';

        $ch = curl_init("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload");

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'file' => new CURLFile($arquivo['tmp_name'], $mime, basename($arquivo['name'])),
                'upload_preset' => $uploadPreset
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 45
        ]);

        $resposta = curl_exec($ch);
        $codigoHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $erroCurl = curl_error($ch);
        curl_close($ch);

        if ($resposta === false || $codigoHttp < 200 || $codigoHttp >= 300) {
            error_log('Cloudinary edição: ' . $erroCurl);
            responder(502, ['sucesso' => false, 'erro' => 'Não foi possível enviar a imagem.']);
        }

        $dadosImagem = json_decode($resposta, true);
        $novaImagemUrl = $dadosImagem['secure_url'] ?? null;

        if (!$novaImagemUrl || mb_strlen($novaImagemUrl) > 255) {
            responder(502, ['sucesso' => false, 'erro' => 'Resposta inválida do serviço de imagens.']);
        }
    }

    if ($novaImagemUrl !== null) {
        $stmt = $conn->prepare(
            'UPDATE desenhos SET nome = ?, ano_lancamento = ?, descricao = ?, imagem = ?, video_url = ? WHERE id_desenho = ?'
        );
        $stmt->bind_param('sisssi', $nome, $ano, $descricao, $novaImagemUrl, $videoUrl, $id);
    } else {
        $stmt = $conn->prepare(
            'UPDATE desenhos SET nome = ?, ano_lancamento = ?, descricao = ?, video_url = ? WHERE id_desenho = ?'
        );
        $stmt->bind_param('sissi', $nome, $ano, $descricao, $videoUrl, $id);
    }

    $stmt->execute();
    $stmt->close();

    responder(200, ['sucesso' => true, 'mensagem' => 'Desenho atualizado com sucesso.']);

} catch (Throwable $e) {
    error_log('Erro ao editar desenho: ' . $e->getMessage());
    responder(500, ['sucesso' => false, 'erro' => 'Não foi possível atualizar o desenho.']);
} finally {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}
