-- ============================================================
-- Clínica Saúde+ — Schema da Base de Dados
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE DATABASE IF NOT EXISTS clinica_saude CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinica_saude;

-- Tabela: médicos
CREATE TABLE IF NOT EXISTS medicos (
    id          INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(150)    NOT NULL,
    email       VARCHAR(180)    NOT NULL UNIQUE,
    senha       VARCHAR(255)    NOT NULL,          -- bcrypt hash
    especialidade VARCHAR(80)   NOT NULL,
    foto        MEDIUMTEXT      NULL,              -- base64 JPEG thumbnail
    criado_em   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela: pacientes
CREATE TABLE IF NOT EXISTS pacientes (
    id          INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    medico_id   INT UNSIGNED    NOT NULL,
    nome        VARCHAR(150)    NOT NULL,
    telefone    VARCHAR(20)     NOT NULL,
    email       VARCHAR(180)    NULL,
    data_nasc   DATE            NULL,
    criado_em   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medico_id) REFERENCES medicos(id) ON DELETE CASCADE,
    UNIQUE KEY uq_paciente_medico (telefone, medico_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela: agendamentos
CREATE TABLE IF NOT EXISTS agendamentos (
    id              INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    medico_id       INT UNSIGNED    NOT NULL,
    paciente_id     INT UNSIGNED    NOT NULL,
    especialidade   ENUM('oftalmo','odontologia','cardiologia') NOT NULL,
    tipo_exame      VARCHAR(80)     NOT NULL,
    data_consulta   DATE            NOT NULL,
    hora_consulta   TIME            NOT NULL,
    observacoes     TEXT            NULL,
    status          ENUM('confirmado','cancelado') DEFAULT 'confirmado',
    criado_em       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medico_id)   REFERENCES medicos(id)   ON DELETE CASCADE,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE,
    INDEX idx_medico_data (medico_id, data_consulta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
