<?php
// api/pacientes.php — Listagem de pacientes
require_once __DIR__ . '/../includes/config.php';

$medico = auth();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// ── LISTAR ─────────────────────────────────────────────────
if ($method === 'GET' && $action === 'listar') {
    $busca = trim($_GET['busca'] ?? '');
    $pdo   = db();

    if ($busca) {
        $like = '%' . $busca . '%';
        $st = $pdo->prepare(
            'SELECT p.*,
                    COUNT(a.id) AS total_consultas
               FROM pacientes p
          LEFT JOIN agendamentos a ON a.paciente_id = p.id AND a.status = "confirmado"
              WHERE p.medico_id = ?
                AND (p.nome LIKE ? OR p.telefone LIKE ?)
           GROUP BY p.id
           ORDER BY p.nome ASC'
        );
        $st->execute([$medico['id'], $like, $like]);
    } else {
        $st = $pdo->prepare(
            'SELECT p.*,
                    COUNT(a.id) AS total_consultas
               FROM pacientes p
          LEFT JOIN agendamentos a ON a.paciente_id = p.id AND a.status = "confirmado"
              WHERE p.medico_id = ?
           GROUP BY p.id
           ORDER BY p.nome ASC'
        );
        $st->execute([$medico['id']]);
    }

    json_response($st->fetchAll());
}

json_response(['erro' => 'Ação desconhecida'], 400);
