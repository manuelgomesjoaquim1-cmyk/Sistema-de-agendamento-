# 🏥 Clínica Saúde+ — Versão PHP + MySQL

## Estrutura do Projeto

```
clinica/
├── index.php                  ← Página principal (frontend + arranque PHP)
├── database.sql               ← Schema da base de dados (executa primeiro)
├── includes/
│   └── config.php             ← Configuração PDO + helpers
└── api/
    ├── auth.php               ← Registo, login, logout, sessão, foto
    ├── agendamentos.php       ← Listar, criar, cancelar, stats
    └── pacientes.php          ← Listar pacientes com busca
```

---

## ⚙️ Instalação

### 1. Base de Dados

Abre o MySQL/MariaDB e executa:

```sql
SOURCE /caminho/para/clinica/database.sql;
```

Ou importa o ficheiro `database.sql` via phpMyAdmin.

### 2. Configuração

Edita `includes/config.php` com as tuas credenciais:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'clinica_saude');
define('DB_USER', 'root');      // ← o teu utilizador MySQL
define('DB_PASS', '');          // ← a tua senha MySQL
```

### 3. Servidor

Coloca a pasta `clinica/` dentro de `htdocs/` (XAMPP) ou `www/` (WAMP/Laragon).

Acede via: `http://localhost/clinica/`

---

## 🔐 O que mudou em relação ao HTML original

| Funcionalidade        | Antes (HTML)             | Agora (PHP + MySQL)                      |
|-----------------------|--------------------------|------------------------------------------|
| Armazenamento         | `localStorage` (browser) | MySQL (servidor)                         |
| Senhas                | Texto simples            | Hash `bcrypt` seguro                     |
| Sessões               | `sessionStorage`         | PHP Sessions (server-side)               |
| Foto de perfil        | `localStorage`           | Coluna `foto` na tabela `medicos`        |
| API                   | Nenhuma                  | REST em PHP (`api/*.php`)                |
| Multi-utilizador real | ❌ (dados locais)        | ✅ (cada médico vê apenas os seus dados) |

---

## 🗄️ Tabelas da Base de Dados

### `medicos`
| Campo         | Tipo           | Descrição                  |
|---------------|----------------|----------------------------|
| id            | INT UNSIGNED   | Chave primária             |
| nome          | VARCHAR(150)   | Nome completo              |
| email         | VARCHAR(180)   | Email único                |
| senha         | VARCHAR(255)   | Hash bcrypt                |
| especialidade | VARCHAR(80)    | Especialidade médica       |
| foto          | MEDIUMTEXT     | Foto em base64 (thumbnail) |
| criado_em     | TIMESTAMP      | Data de registo            |

### `pacientes`
| Campo      | Tipo           | Descrição                               |
|------------|----------------|-----------------------------------------|
| id         | INT UNSIGNED   | Chave primária                          |
| medico_id  | INT UNSIGNED   | FK → medicos                            |
| nome       | VARCHAR(150)   | Nome do paciente                        |
| telefone   | VARCHAR(20)    | Telefone (único por médico)             |
| email      | VARCHAR(180)   | Email (opcional)                        |
| data_nasc  | DATE           | Data de nascimento                      |
| criado_em  | TIMESTAMP      | Data de registo                         |

### `agendamentos`
| Campo          | Tipo           | Descrição                          |
|----------------|----------------|------------------------------------|
| id             | INT UNSIGNED   | Chave primária                     |
| medico_id      | INT UNSIGNED   | FK → medicos                       |
| paciente_id    | INT UNSIGNED   | FK → pacientes                     |
| especialidade  | ENUM           | oftalmo / odontologia / cardiologia|
| tipo_exame     | VARCHAR(80)    | Código do exame                    |
| data_consulta  | DATE           | Data da consulta                   |
| hora_consulta  | TIME           | Hora da consulta                   |
| observacoes    | TEXT           | Notas adicionais                   |
| status         | ENUM           | confirmado / cancelado             |
| criado_em      | TIMESTAMP      | Data de criação                    |

---

## 📡 Endpoints da API

### Auth (`api/auth.php`)
| Método | Ação       | Descrição              |
|--------|------------|------------------------|
| POST   | `registar` | Criar conta médico     |
| POST   | `login`    | Autenticar             |
| POST   | `logout`   | Terminar sessão        |
| GET    | `sessao`   | Verificar sessão atual |
| POST   | `foto`     | Atualizar foto perfil  |

### Agendamentos (`api/agendamentos.php`) — requer auth
| Método | Ação      | Descrição               |
|--------|-----------|-------------------------|
| GET    | `listar`  | Todos os agendamentos   |
| POST   | `criar`   | Novo agendamento        |
| DELETE | `cancelar`| Cancelar (soft delete)  |
| GET    | `stats`   | Estatísticas dashboard  |

### Pacientes (`api/pacientes.php`) — requer auth
| Método | Ação     | Descrição                    |
|--------|----------|------------------------------|
| GET    | `listar` | Listar com busca opcional    |

---

## ✅ Requisitos do Servidor

- PHP 7.4+ (recomendado: 8.1+)
- MySQL 5.7+ ou MariaDB 10.3+
- Extensão PDO + PDO_MySQL habilitada
