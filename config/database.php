<?php
// Configuração do banco de dados
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'usuario_app';
$db_password = getenv('DB_PASSWORD') ?: 'senha123';
$db_name = getenv('DB_NAME') ?: 'usuarios_db';

try {
    // Conectar ao banco de dados usando MySQLi
    $conexao = new mysqli($db_host, $db_user, $db_password, $db_name);

    // Verificar conexão
    if ($conexao->connect_error) {
        die("Erro na conexão: " . $conexao->connect_error);
    }

    // Configurar charset
    $conexao->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
