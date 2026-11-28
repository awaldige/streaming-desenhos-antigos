
<?php

$configPath = __DIR__ . '/config.local.php';

if (!is_file($configPath)) {
    $configPath = '/etc/secrets/config.local.php';
}

if (!is_file($configPath)) {
    http_response_code(500);
    exit('Configuração do banco de dados indisponível.');
}

$config = require $configPath;

$campos = ['host', 'port', 'database', 'username', 'password'];

foreach ($campos as $campo) {
    if (!isset($config[$campo]) || $config[$campo] === '') {
        http_response_code(500);
        exit('Configuração do banco de dados inválida.');
    }
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = mysqli_init();

if ($conn === false) {
    http_response_code(500);
    exit('Não foi possível inicializar a conexão.');
}

mysqli_ssl_set($conn, null, null, null, null, null);

try {
    $conectar = mysqli_real_connect(
        $conn,
        $config['host'],
        $config['username'],
        $config['password'],
        $config['database'],
        (int) $config['port'],
        null,
        !empty($config['ssl']) ? MYSQLI_CLIENT_SSL : 0
    );

    if (!$conectar) {
        throw new RuntimeException('Falha na conexão.');
    }

    mysqli_set_charset($conn, 'utf8mb4');

} catch (Throwable $e) {
    error_log('Erro na conexão com o banco de dados: ' . $e->getMessage());
    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados.');
}
