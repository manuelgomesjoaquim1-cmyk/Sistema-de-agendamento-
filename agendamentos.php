<?php
// api/agendamentos.php — CRUD de agendamentos
require_once __DIR__ . '/../includes/config.php';

$medico = auth();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// ── LISTAR ─────────────────────────────────────────────────
if ($method === 'GET' && $action === 'listar') {
    $st = db()->prepare(
        'SELECT a.*, p.nome AS paciente_nome, p.telefone AS paciente_telefone
           FROM agendamentos a
           JOIN pacientes p ON p.id = a.paciente_id
          WHERE a.medico_id = ? AND a.status = "confirmado"
          ORDER BY a.data_consulta ASC, a.hora_consulta ASC'
    );
    $st->execute([$medico['id']]);
    json_response($st->fetchAll());
}

// ── CRIAR ──────────────────────────────────────────────────
if ($method === 'POST' && $action === 'criar') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];

    $nome_pac  = trim($body['nome']         ?? '');
    $telefone  = trim($body['telefone']     ?? '');
    $email_pac = strtolower(trim($body['email'] ?? ''));
    $nasc      = $body['data_nasc']         ?? null;
    $espec     = $body['especialidade']     ?? '';
    $exame     = $body['tipo_exame']        ?? '';
    $data      = $body['data_consulta']     ?? '';
    $hora      = $body['hora_consulta']     ?? '';
    $obs       = trim($body['observacoes']  ?? '');

    // Validações
    $espec_validas = ['oftalmo', 'odontologia', 'cardiologia'];
    if (!$nome_pac || !$telefone || !$espec || !$exame || !$data || !$hora) {
        json_response(['erro' => 'Campos obrigatórios em falta'], 422);
    }
    if (!preg_match('/^\d{9}$/', $telefone)) {
        json_response(['erro' => 'Telefone deve ter 9 dígitos'], 422);
    }
    if (!in_array($espec, $espec_validas)) {
        json_response(['erro' => 'Especialidade inválida'], 422);
    }
    if ($data < date('Y-m-d')) {
        json_response(['erro' => 'Não podes agendar para uma data passada'], 422);
    }

    $pdo = db();

    // Upsert paciente (telefone + medico_id = chave única)
    $st = $pdo->prepare(
        'SELECT id FROM pacientes WHERE telefone = ? AND medico_id = ?'
    );
    $st->execute([$telefone, $medico['id']]);
    $paciente = $st->fetch();

    if ($paciente) {
        $paciente_id = $paciente['id'];
    } else {
        $st = $pdo->prepare(
            'INSERT INTO pacientes (medico_id, nome, telefone, email, data_nasc)
             VALUES (?, ?, ?, ?, ?)'
        );
        $st->execute([
            $medico['id'],
            $nome_pac,
            $telefone,
            $email_pac ?: null,
            $nasc ?: null,
        ]);
        $paciente_id = (int) $pdo->lastInsertId();
    }

    // Inserir agendamento
    $st = $pdo->prepare(
        'INSERT INTO agendamentos
         (medico_id, paciente_id, especialidade, tipo_exame, data_consulta, hora_consulta, observacoes)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $st->execute([
        $medico['id'],
        $paciente_id,
        $espec,
        $exame,
        $data,
        $hora,
        $obs ?: null,
    ]);

    json_response(['sucesso' => true, 'id' => (int) $pdo->lastInsertId()]);
}

// ── CANCELAR ───────────────────────────────────────────────
if ($method === 'DELETE' && $action === 'cancelar') {
    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) json_response(['erro' => 'ID em falta'], 422);

    $st = db()->prepare(
        'UPDATE agendamentos SET status = "cancelado"
          WHERE id = ? AND medico_id = ?'
    );
    $st->execute([$id, $medico['id']]);

    if ($st->rowCount() === 0) {
        json_response(['erro' => 'Agendamento não encontrado ou sem permissão'], 404);
    }

    json_response(['sucesso' => true]);
}

// ── ESTATÍSTICAS ───────────────────────────────────────────
if ($method === 'GET' && $action === 'stats') {
    $today     = date('Y-m-d');
    $weekStart = date('Y-m-d', strtotime('last Sunday'));

    $pdo = db();

    // Hoje
    $st = $pdo->prepare(
        'SELECT COUNT(*) FROM agendamentos
          WHERE medico_id = ? AND data_consulta = ? AND status = "confirmado"'
    );
    $st->execute([$medico['id'], $today]);
    $hoje = (int) $st->fetchColumn();

    // Por especialidade esta semana
    $st = $pdo->prepare(
        'SELECT especialidade, COUNT(*) as total FROM agendamentos
          WHERE medico_id = ? AND data_consulta >= ? AND status = "confirmado"
          GROUP BY especialidade'
    );
    $st->execute([$medico['id'], $weekStart]);
    $por_espec = ['oftalmo' => 0, 'odontologia' => 0, 'cardiologia' => 0];
    foreach ($st->fetchAll() as $row) {
        $por_espec[$row['especialidade']] = (int) $row['total'];
    }

    json_response([
        'hoje'       => $hoje,
        'oftalmo'    => $por_espec['oftalmo'],
        'odontologia'=> $por_espec['odontologia'],
        'cardiologia'=> $por_espec['cardiologia'],
    ]);
}

json_response(['erro' => 'Ação desconhecida'], 400);
