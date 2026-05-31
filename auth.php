<?php
// api/auth.php — Registo, login, logout, perfil, foto
require_once __DIR__ . '/../includes/config.php';

$action = $_GET['action'] ?? '';

// ── REGISTO ────────────────────────────────────────────────
if ($action === 'registar') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];

    $nome         = trim($body['nome']         ?? '');
    $email        = strtolower(trim($body['email'] ?? ''));
    $senha        = $body['senha']             ?? '';
    $especialidade = trim($body['especialidade'] ?? '');

    // Validações básicas (o front já valida mas o back confirma)
    if (!$nome || !$email || !$senha || !$especialidade) {
        json_response(['erro' => 'Campos obrigatórios em falta'], 422);
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_response(['erro' => 'Email inválido'], 422);
    }

    $pdo = db();

    // Verificar duplicado
    $st = $pdo->prepare('SELECT id FROM medicos WHERE email = ?');
    $st->execute([$email]);
    if ($st->fetch()) {
        json_response(['erro' => 'Este email já está registado'], 409);
    }

    $hash = password_hash($senha, PASSWORD_BCRYPT);
    $st = $pdo->prepare(
        'INSERT INTO medicos (nome, email, senha, especialidade) VALUES (?, ?, ?, ?)'
    );
    $st->execute([$nome, $email, $hash, $especialidade]);

    json_response(['sucesso' => true, 'mensagem' => 'Conta criada com sucesso']);
}

// ── LOGIN ──────────────────────────────────────────────────
if ($action === 'login') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];

    $email = strtolower(trim($body['email'] ?? ''));
    $senha = $body['senha'] ?? '';

    if (!$email || !$senha) {
        json_response(['erro' => 'Credenciais em falta'], 422);
    }

    $st = db()->prepare('SELECT * FROM medicos WHERE email = ?');
    $st->execute([$email]);
    $medico = $st->fetch();

    if (!$medico || !password_verify($senha, $medico['senha'])) {
        json_response(['erro' => 'Credenciais inválidas'], 401);
    }

    // Guardar na sessão sem a senha
    unset($medico['senha']);
    $_SESSION['medico'] = $medico;

    json_response(['sucesso' => true, 'medico' => $medico]);
}

// ── LOGOUT ─────────────────────────────────────────────────
if ($action === 'logout') {
    session_destroy();
    json_response(['sucesso' => true]);
}

// ── SESSÃO ATUAL ───────────────────────────────────────────
if ($action === 'sessao') {
    if (!empty($_SESSION['medico'])) {
        json_response(['autenticado' => true, 'medico' => $_SESSION['medico']]);
    }
    json_response(['autenticado' => false]);
}

// ── ATUALIZAR FOTO ─────────────────────────────────────────
if ($action === 'foto') {
    $medico = auth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? [];
    $foto   = $body['foto'] ?? '';  // base64 data-url

    if (!$foto) {
        json_response(['erro' => 'Foto em falta'], 422);
    }

    // Limite: ~300KB de base64
    if (strlen($foto) > 400000) {
        json_response(['erro' => 'Foto demasiado grande (máx. 300 KB após compressão)'], 413);
    }

    $st = db()->prepare('UPDATE medicos SET foto = ? WHERE id = ?');
    $st->execute([$foto, $medico['id']]);

    // Actualizar sessão
    $_SESSION['medico']['foto'] = $foto;

    json_response(['sucesso' => true, 'foto' => $foto]);
}

json_response(['erro' => 'Ação desconhecida'], 400);
