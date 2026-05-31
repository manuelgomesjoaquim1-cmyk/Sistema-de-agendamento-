<?php
// ============================================================
// config.php — Configuração da base de dados
// ============================================================
// Edita estas constantes antes de colocar em produção

define('DB_HOST', 'localhost');
define('DB_NAME', 'clinica_saude');
define('DB_USER', 'root');        // ← altera para o teu utilizador
define('DB_PASS', '');            // ← altera para a tua senha
define('DB_CHARSET', 'utf8mb4');

// Sessão segura
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

// ── Ligação PDO singleton ──────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// ── Helper: resposta JSON ──────────────────────────────────
function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Helper: médico autenticado ──────────────────────────────
function auth(): array {
    if (empty($_SESSION['medico'])) {
        json_response(['erro' => 'Não autenticado'], 401);
    }
    return $_SESSION['medico'];
}
