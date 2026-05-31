<?php
// index.php — Clínica Saúde+ | Sistema Completo
require_once __DIR__ . '/includes/config.php';

// Se já tiver sessão, envia dados do médico para o JS (evita flash de login)
$medico_sessao = $_SESSION['medico'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Clínica Saúde+ | Sistema Completo</title>
<style>
:root {
  --azul: #0f172a;
  --azul-claro: #3b82f6;
  --laranja: #f59e0b;
  --cinza: #f1f5f9;
  --branco: #ffffff;
  --vermelho: #ef4444;
  --verde: #10b981;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--cinza); color: #0f172a; }
.hidden { display: none!important; }
.error-msg { color: var(--vermelho); font-size: 0.85rem; margin-top: -12px; margin-bottom: 12px; display: none; }
.login-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--azul), var(--azul-claro)); padding: 20px; }
.login-box { background: white; padding: 40px; border-radius: 16px; width: 100%; max-width: 420px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
.login-box h1 { text-align: center; margin-bottom: 30px; color: var(--azul); }
.login-box input,.login-box select { width: 100%; padding: 14px; margin-bottom: 4px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; }
.login-box input:focus,.modal-content input:focus,.modal-content select:focus,.modal-content textarea:focus { outline: none; border-color: var(--azul-claro); box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
.login-box input.error,.modal-content input.error,.modal-content select.error { border-color: var(--vermelho); }
.btn { width: 100%; padding: 14px; background: var(--azul-claro); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: 0.2s; margin-bottom: 8px; }
.btn:hover { background: #2563eb; transform: translateY(-2px); }
.btn-secondary { background: var(--cinza); color: #334155; }
.btn-secondary:hover { background: #e2e8f0; transform: translateY(-2px); }
.btn-danger { background: var(--vermelho); }
.btn-danger:hover { background: #dc2626; }
.btn-oftalmo { background: linear-gradient(135deg, var(--azul-claro), #60a5fa); }
.btn-odontologia { background: linear-gradient(135deg, var(--laranja), #fbbf24); }
.btn-cardiologia { background: linear-gradient(135deg, var(--vermelho), #f87171); }
.toggle-link { text-align: center; margin-top: 16px; color: var(--azul-claro); cursor: pointer; font-weight: 500; }
header { background: linear-gradient(135deg, var(--azul), var(--azul-claro)); padding: 20px; color: white; box-shadow: 0 4px 20px rgba(0,0,0,0.12); }
.header-content { max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
.container { max-width: 1400px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 300px 1fr; gap: 30px; }
.sidebar { background: var(--branco); padding: 24px; border-radius: 16px; height: fit-content; box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
.sidebar h3 { margin-bottom: 18px; color: var(--azul); font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px; }
.main { background: var(--branco); padding: 32px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
.stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 30px; }
.stat-card { background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 22px; border-radius: 12px; text-align: center; border-left: 4px solid var(--azul-claro); }
.stat-card h3 { color: var(--azul); font-size: 2.2rem; margin-bottom: 4px; }
.nav-btn { padding: 10px 18px; background: var(--branco); color: var(--azul); border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.2s; }
.nav-btn:hover { background: var(--azul-claro); color: white; border-color: var(--azul-claro); transform: translateY(-2px); }
.calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; }
.day-header { font-weight: 700; text-align: center; padding: 12px; color: var(--azul); }
.day { min-height: 130px; background: var(--cinza); padding: 10px; border-radius: 10px; font-size: 0.85rem; }
.appointment { padding: 5px 8px; border-radius: 6px; margin-top: 5px; font-size: 0.75rem; color: white; cursor: pointer; font-weight: 500; }
.appt-oftalmo { background: var(--azul-claro); }
.appt-odontologia { background: var(--laranja); }
.appt-cardiologia { background: var(--vermelho); }
.modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center; padding: 20px; }
.modal.active { display: flex; }
.modal-content { background: var(--branco); padding: 32px; border-radius: 16px; width: 100%; max-width: 650px; max-height: 90vh; overflow-y: auto; }
.modal-content label { display: block; font-weight: 600; margin-bottom: 6px; color: var(--azul); font-size: 0.9rem; }
.modal-content input,.modal-content select,.modal-content textarea { width: 100%; padding: 12px; margin-bottom: 4px; border: 2px solid #e2e8f0; border-radius: 8px; font-family: inherit; font-size: 0.95rem; }
.list-item { padding: 18px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
.badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
.badge-oftalmo { background: #dbeafe; color: #1e40af; }
.badge-odontologia { background: #fef3c7; color: #92400e; }
.badge-cardiologia { background: #fee2e2; color: #991b1b; }
.tabs { display: flex; gap: 8px; margin-bottom: 25px; border-bottom: 2px solid #e2e8f0; flex-wrap: wrap; }
.tab { padding: 12px 24px; background: none; border: none; cursor: pointer; font-weight: 600; color: #64748b; border-bottom: 3px solid transparent; }
.tab.active { color: var(--azul-claro); border-bottom-color: var(--azul-claro); }
@media (max-width: 968px) {
  .container { grid-template-columns: 1fr; }
  .stats { grid-template-columns: repeat(2, 1fr); }
  .calendar-grid { grid-template-columns: repeat(1, 1fr); }
}

/* ===== MODAL PERFIL ===== */
.profile-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); backdrop-filter:blur(4px); z-index:1000; align-items:center; justify-content:center; padding:16px; }
.profile-modal.active { display:flex; }
.profile-card { background:white; border-radius:20px; width:100%; max-width:440px; max-height:calc(100vh - 32px); overflow-y:auto; box-shadow:0 24px 60px rgba(0,0,0,0.25); display:flex; flex-direction:column; }
.profile-banner { background:linear-gradient(135deg, #0f172a, #3b82f6); padding:28px 24px 44px; position:relative; flex-shrink:0; }
.profile-avatar-wrap { position:relative; width:80px; margin:0 auto 12px; }
.profile-avatar { width:80px; height:80px; border-radius:50%; background:white; display:flex; align-items:center; justify-content:center; font-size:2.2rem; box-shadow:0 4px 20px rgba(0,0,0,0.3); overflow:hidden; }
.profile-avatar img { width:100%; height:100%; object-fit:cover; border-radius:50%; }
.profile-photo-btn { position:absolute; bottom:0; right:-4px; width:28px; height:28px; border-radius:50%; background:#3b82f6; border:2px solid white; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:0.72rem; transition:0.2s; padding:0; outline:none; }
.profile-photo-btn:hover { background:#2563eb; transform:scale(1.12); box-shadow:0 2px 8px rgba(59,130,246,0.5); }
.profile-banner h2 { color:white; text-align:center; font-size:1.25rem; margin-bottom:3px; }
.profile-banner p { color:rgba(255,255,255,0.75); text-align:center; font-size:0.85rem; }
.profile-badge { display:inline-block; background:rgba(255,255,255,0.2); color:white; padding:3px 12px; border-radius:20px; font-size:0.78rem; font-weight:600; margin-top:8px; }
.profile-body { padding:20px 24px 24px; margin-top:-22px; flex:1; }
.profile-info-grid { display:grid; gap:10px; }
.profile-info-item { background:#f8fafc; border-radius:10px; padding:12px 14px; display:flex; align-items:center; gap:12px; border:1px solid #e2e8f0; }
.profile-info-icon { font-size:1.3rem; flex-shrink:0; }
.profile-info-label { font-size:0.7rem; color:#64748b; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:1px; }
.profile-info-value { font-size:0.95rem; font-weight:600; color:#0f172a; word-break:break-all; }
.profile-stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-top:12px; }
.profile-stat { background:linear-gradient(135deg,#f8fafc,#e2e8f0); border-radius:10px; padding:12px 8px; text-align:center; border-left:3px solid #3b82f6; }
.profile-stat h4 { font-size:1.4rem; color:#0f172a; margin-bottom:2px; }
.profile-stat small { color:#64748b; font-size:0.7rem; }

.swal-overlay {
  position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0,0,0,0.55); backdrop-filter: blur(3px);
  z-index: 9000; display: flex; align-items: center; justify-content: center; padding: 20px;
}
.swal-box {
  background: #fff; border-radius: 20px; padding: 32px 28px 24px;
  width: 100%; max-width: 440px;
  box-shadow: 0 24px 60px rgba(0,0,0,0.18);
  font-family: 'Segoe UI', system-ui, sans-serif;
  animation: swalIn 0.25s ease;
  position: relative;
}
@keyframes swalIn {
  from { transform: scale(0.88); opacity: 0; }
  to   { transform: scale(1);    opacity: 1; }
}
.swal-icon { font-size: 2.8rem; text-align: center; margin-bottom: 12px; }
.swal-title { font-size: 1.25rem; font-weight: 700; color: #0f172a; text-align: center; margin-bottom: 8px; }
.swal-html { font-size: 0.93rem; color: #475569; text-align: center; margin-bottom: 22px; line-height: 1.6; }
.swal-actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.swal-btn {
  padding: 10px 22px; border: none; border-radius: 10px;
  font-weight: 600; font-size: 0.9rem; cursor: pointer;
  transition: transform 0.15s, opacity 0.15s;
}
.swal-btn:hover { transform: translateY(-2px); opacity: 0.9; }
.swal-progress-bar-wrap {
  position: absolute; bottom: 0; left: 0; width: 100%;
  height: 5px; border-radius: 0 0 20px 20px; overflow: hidden; background: #e2e8f0;
}
.swal-progress-bar {
  height: 100%; background: linear-gradient(90deg, #3b82f6, #10b981);
  animation: swalProgress linear forwards;
}
@keyframes swalProgress {
  from { width: 100%; }
  to   { width: 0%; }
}
</style>
</head>
<body>

<div class="login-wrapper" id="login-wrapper">
  <div class="login-box">
    <h1> Clínica Saúde+</h1>
    <div id="login-form">
      <input type="email" id="login-email" placeholder="Email">
      <div class="error-msg" id="login-email-error">Preenche o email</div>
      <input type="password" id="login-password" placeholder="Senha">
      <div class="error-msg" id="login-password-error">Preenche a senha</div>
      <button class="btn" onclick="login()">Entrar</button>
      <p class="toggle-link" onclick="toggleForm()">Não tem conta? Registar</p>
    </div>
    <div id="register-form" class="hidden">
      <input type="text" id="reg-name" placeholder="Nome completo">
      <div class="error-msg" id="reg-name-error">Preenche o nome</div>
      <input type="email" id="reg-email" placeholder="Email">
      <div class="error-msg" id="reg-email-error">Email inválido</div>
      <input type="password" id="reg-password" placeholder="Senha">
      <div class="error-msg" id="reg-password-error">Preenche a senha</div>
      <select id="reg-specialty">
        <option value="" disabled selected>Especialidade</option>
        <option value="Oftalmologia">Oftalmologia</option>
        <option value="Odontologia">Odontologia</option>
        <option value="Cardiologia">Cardiologia</option>
      </select>
      <div class="error-msg" id="reg-specialty-error">Seleciona a especialidade</div>
      <button class="btn" onclick="register()">Registar</button>
      <p class="toggle-link" onclick="toggleForm()">Já tem conta? Entrar</p>
    </div>
  </div>
</div>

<div id="app-wrapper" class="hidden">
  <header>
    <div class="header-content">
      <h1>🏥 Clínica Saúde+</h1>
      <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
        <span id="doctor-name" style="font-weight:600;"></span>
        <button onclick="openDoctorProfile()" style="padding:8px 16px;background:rgba(255,255,255,0.15);color:white;border:2px solid rgba(255,255,255,0.4);border-radius:8px;cursor:pointer;font-weight:600;transition:0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">👤 Meu Perfil</button>
        <button onclick="logout()" style="padding:8px 16px;background:white;color:#0f172a;border:none;border-radius:6px;cursor:pointer;font-weight:600;">Sair</button>
      </div>
    </div>
  </header>

  <div class="container">
    <div class="sidebar">
      <h3>Novo Atendimento</h3>
      <button class="btn btn-oftalmo"    onclick="openModal('oftalmo')">👁️ Oftalmologia</button>
      <button class="btn btn-odontologia" onclick="openModal('odontologia')">🦷 Odontologia</button>
      <button class="btn btn-cardiologia" onclick="openModal('cardiologia')">❤️ Cardiologia</button>
      <h3 style="margin-top:30px;">Navegação</h3>
      <button class="btn btn-secondary" onclick="showTab('calendar')">📅 Calendário</button>
      <button class="btn btn-secondary" onclick="showTab('appointments')">📋 Agendamentos</button>
      <button class="btn btn-secondary" onclick="showTab('patients')">👥 Pacientes</button>
    </div>

    <div class="main">
      <div id="calendar-tab">
        <div class="stats">
          <div class="stat-card"><h3 id="stat-today">0</h3><p>Hoje</p></div>
          <div class="stat-card"><h3 id="stat-oftalmo">0</h3><p>Oftalmologia</p></div>
          <div class="stat-card"><h3 id="stat-odontologia">0</h3><p>Odontologia</p></div>
          <div class="stat-card"><h3 id="stat-cardiologia">0</h3><p>Cardiologia</p></div>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
          <h2 id="month-year"></h2>
          <div style="display:flex; gap:12px;">
            <button class="nav-btn" onclick="changeMonth(-1)">← Anterior</button>
            <button class="nav-btn" onclick="changeMonth(1)">Próximo →</button>
          </div>
        </div>
        <div class="calendar-grid" id="calendar-grid"></div>
      </div>

      <div id="appointments-tab" class="hidden">
        <h2>Agendamentos</h2>
        <div class="tabs">
          <button class="tab active" onclick="filterAppt('todos', event)">Todos</button>
          <button class="tab" onclick="filterAppt('oftalmo', event)">Oftalmologia</button>
          <button class="tab" onclick="filterAppt('odontologia', event)">Odontologia</button>
          <button class="tab" onclick="filterAppt('cardiologia', event)">Cardiologia</button>
        </div>
        <div id="appointments-list"></div>
      </div>

      <div id="patients-tab" class="hidden">
        <h2>Pacientes</h2>
        <input type="text" id="search-patient" placeholder="Buscar por nome ou telefone..."
               oninput="renderPatients()" style="width:100%; padding:12px; margin-bottom:20px; border:2px solid #e2e8f0; border-radius:8px;">
        <div id="patients-list"></div>
      </div>
    </div>
  </div>
</div>

<!-- MODAL AGENDAMENTO -->
<div class="modal" id="modal">
  <div class="modal-content">
    <h3 id="modal-title" style="margin-bottom:18px; color:var(--azul);">Novo Agendamento</h3>
    <label>Nome do Paciente</label>
    <input type="text" id="patient-name" placeholder="Nome completo">
    <div class="error-msg" id="patient-name-error">Preenche o nome</div>
    <label>Telefone</label>
    <input type="tel" id="patient-phone" placeholder="Telefone 9 dígitos" maxlength="9">
    <div class="error-msg" id="patient-phone-error">Telefone deve ter 9 dígitos</div>
    <label>Email</label>
    <input type="email" id="patient-email" placeholder="Email">
    <div class="error-msg" id="patient-email-error">Email inválido</div>
    <label>Data de Nascimento</label>
    <input type="date" id="patient-birth">
    <label>Tipo de Exame</label>
    <select id="appt-type"></select>
    <div class="error-msg" id="appt-type-error">Escolhe o exame</div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:16px;">
      <div>
        <label>Data da Consulta</label>
        <input type="date" id="appt-date">
        <div class="error-msg" id="appt-date-error">Escolhe a data</div>
      </div>
      <div>
        <label>Hora</label>
        <input type="time" id="appt-time">
        <div class="error-msg" id="appt-time-error">Escolhe a hora</div>
      </div>
    </div>
    <label style="margin-top:12px;">Observações</label>
    <textarea id="notes" placeholder="Observações" rows="3"></textarea>
    <div style="display:flex; gap:12px; margin-top:16px;">
      <button class="btn" style="flex:1;" onclick="saveAppointment()">Confirmar</button>
      <button class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
    </div>
  </div>
</div>

<!-- MODAL PERFIL -->
<div class="profile-modal" id="profile-modal">
  <div class="profile-card">
    <div class="profile-banner">
      <div class="profile-avatar-wrap">
        <div class="profile-avatar" id="profile-avatar-display">👨‍⚕️</div>
        <button class="profile-photo-btn" type="button"
                onclick="document.getElementById('profile-photo-input').click()" title="Alterar foto">📷</button>
        <input type="file" id="profile-photo-input" accept="image/jpeg,image/png,image/webp,image/gif"
               style="position:absolute;width:1px;height:1px;opacity:0;pointer-events:none;"
               onchange="uploadProfilePhoto(event)">
      </div>
      <h2 id="profile-name">—</h2>
      <p id="profile-email-banner">—</p>
      <div><span class="profile-badge" id="profile-specialty-badge">—</span></div>
    </div>
    <div class="profile-body">
      <div class="profile-info-grid">
        <div class="profile-info-item">
          <div class="profile-info-icon">📧</div>
          <div>
            <div class="profile-info-label">Email</div>
            <div class="profile-info-value" id="profile-email">—</div>
          </div>
        </div>
        <div class="profile-info-item">
          <div class="profile-info-icon">🏥</div>
          <div>
            <div class="profile-info-label">Especialidade</div>
            <div class="profile-info-value" id="profile-specialty">—</div>
          </div>
        </div>
      </div>
      <div class="profile-stats-row">
        <div class="profile-stat"><h4 id="pstat-total">0</h4><small>Agendamentos</small></div>
        <div class="profile-stat"><h4 id="pstat-patients">0</h4><small>Pacientes</small></div>
        <div class="profile-stat"><h4 id="pstat-today">0</h4><small>Hoje</small></div>
      </div>
      <button class="btn btn-secondary" onclick="closeDoctorProfile()" style="margin-top:20px; width:100%;">Fechar</button>
    </div>
  </div>
</div>

<script>
/* ============================================================
   SWAL NATIVO
   ============================================================ */
const Swal = {
  fire(opts) {
    return new Promise(resolve => {
      const iconMap = { success:'✅', error:'❌', warning:'⚠️', question:'❓', info:'ℹ️' };
      const iconEl    = opts.icon  ? `<div class="swal-icon">${iconMap[opts.icon]||''}</div>` : '';
      const titleEl   = opts.title ? `<div class="swal-title">${opts.title}</div>` : '';
      const htmlEl    = opts.html  ? `<div class="swal-html">${opts.html}</div>` :
                        opts.text  ? `<div class="swal-html">${opts.text}</div>` : '';
      const confirmColor = opts.confirmButtonColor || '#3b82f6';
      const cancelColor  = opts.cancelButtonColor  || '#64748b';
      const cancelBtn    = opts.showCancelButton
        ? `<button class="swal-btn" id="swal-cancel" style="background:${cancelColor};color:#fff;">${opts.cancelButtonText||'Cancelar'}</button>`
        : '';
      const confirmBtn   = `<button class="swal-btn" id="swal-confirm" style="background:${confirmColor};color:#fff;">${opts.confirmButtonText||'OK'}</button>`;
      const actions      = opts.reverseButtons
        ? `<div class="swal-actions">${cancelBtn}${confirmBtn}</div>`
        : `<div class="swal-actions">${confirmBtn}${cancelBtn}</div>`;
      const timerBar = (opts.timer && opts.timerProgressBar)
        ? `<div class="swal-progress-bar-wrap"><div class="swal-progress-bar" style="animation-duration:${opts.timer}ms;"></div></div>`
        : '';

      const overlay = document.createElement('div');
      overlay.className = 'swal-overlay';
      overlay.innerHTML = `<div class="swal-box">${iconEl}${titleEl}${htmlEl}${opts.showConfirmButton===false?'':actions}${timerBar}</div>`;
      document.body.appendChild(overlay);

      const cleanup = val => { overlay.remove(); resolve(val); };
      if (opts.showConfirmButton === false) {
        if (opts.timer) setTimeout(() => cleanup({ isConfirmed:false, isDismissed:true }), opts.timer);
        return;
      }
      overlay.querySelector('#swal-confirm').addEventListener('click', () => cleanup({ isConfirmed:true }));
      const cEl = overlay.querySelector('#swal-cancel');
      if (cEl) cEl.addEventListener('click', () => cleanup({ isConfirmed:false, isDismissed:true }));
      if (opts.timer) setTimeout(() => { overlay.remove(); resolve({ isConfirmed:false, isDismissed:true }); }, opts.timer);
    });
  }
};

/* ============================================================
   ESTADO
   ============================================================ */
let currentDoctor = <?= $medico_sessao ? json_encode($medico_sessao) : 'null' ?>;
let allAppointments = [];   // cache local dos agendamentos
let currentTab    = 'calendar';
let currentFilter = 'todos';
let currentDate   = new Date();
const emailRegex  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const gmailRegex  = /^[a-zA-Z0-9._%+\-]+@gmail\.com$/i;

const exames = {
  oftalmo: [
    { value:'acuidade-visual',            text:'Acuidade Visual' },
    { value:'refracao',                   text:'Refração' },
    { value:'tonometria',                 text:'Tonometria' },
    { value:'tomografia-coerencia-optica',text:'Tomografia de Coerência Óptica' }
  ],
  odontologia: [
    { value:'exame-clinico-visual',       text:'Exame Clínico Visual' },
    { value:'sondagem-periodontal',       text:'Sondagem Periodontal' },
    { value:'exame-microbiologico',       text:'Exame Microbiológico' }
  ],
  cardiologia: [
    { value:'troponina',                  text:'Troponina' },
    { value:'eletrocardiograma',          text:'Eletrocardiograma ECG' },
    { value:'ecocardiograma',             text:'Ecocardiograma' },
    { value:'teste-ergometrico',          text:'Teste Ergométrico' }
  ]
};

/* ============================================================
   API HELPERS
   ============================================================ */
async function api(url, method = 'GET', body = null) {
  const opts = { method, headers: { 'Content-Type': 'application/json' } };
  if (body) opts.body = JSON.stringify(body);
  const res  = await fetch(url, opts);
  const data = await res.json();
  if (!res.ok) throw new Error(data.erro || 'Erro desconhecido');
  return data;
}

/* ============================================================
   AUTH
   ============================================================ */
function toggleForm() {
  document.getElementById('login-form').classList.toggle('hidden');
  document.getElementById('register-form').classList.toggle('hidden');
  clearErrors();
}

function clearErrors() {
  document.querySelectorAll('.error-msg').forEach(e => e.style.display = 'none');
  document.querySelectorAll('input.error, select.error').forEach(e => e.classList.remove('error'));
}

function showError(id, msg) {
  const errEl = document.getElementById(id);
  if (!errEl) return;
  errEl.style.display = 'block';
  errEl.textContent   = msg;
  const field = document.getElementById(id.replace('-error', ''));
  if (field) field.classList.add('error');
}

async function register() {
  clearErrors();
  let valid = true;
  const nome         = document.getElementById('reg-name').value.trim();
  const email        = document.getElementById('reg-email').value.trim().toLowerCase();
  const senha        = document.getElementById('reg-password').value.trim();
  const especialidade = document.getElementById('reg-specialty').value;

  if (!nome)                          { showError('reg-name-error',      'Preenche o nome');              valid = false; }
  if (!email)                         { showError('reg-email-error',     'Preenche o email');             valid = false; }
  else if (!gmailRegex.test(email))   { showError('reg-email-error',     'O email deve ser @gmail.com'); valid = false; }
  if (!senha)                         { showError('reg-password-error',  'Preenche a senha');             valid = false; }
  if (!especialidade)                 { showError('reg-specialty-error', 'Seleciona a especialidade');    valid = false; }
  if (!valid) return;

  try {
    await api('api/auth.php?action=registar', 'POST', { nome, email, senha, especialidade });
    await Swal.fire({
      title: 'Conta criada com sucesso!',
      html:  `<p>Bem-vindo(a), <b>${nome}</b>!<br>Faz login para aceder ao sistema.</p>`,
      icon:  'success',
      confirmButtonColor: '#3b82f6',
      confirmButtonText:  'Fazer login →'
    });
    toggleForm();
  } catch (err) {
    if (err.message.includes('email')) showError('reg-email-error', err.message);
    else Swal.fire({ title:'Erro', html:`<p>${err.message}</p>`, icon:'error', confirmButtonColor:'#ef4444' });
  }
}

async function login() {
  clearErrors();
  let valid = true;
  const email = document.getElementById('login-email').value.trim().toLowerCase();
  const senha = document.getElementById('login-password').value.trim();

  if (!email)                          { showError('login-email-error',    'Preenche o email'); valid = false; }
  else if (!gmailRegex.test(email))    { showError('login-email-error',    'O email deve ser @gmail.com'); valid = false; }
  if (!senha)                          { showError('login-password-error', 'Preenche a senha'); valid = false; }
  if (!valid) return;

  try {
    const data = await api('api/auth.php?action=login', 'POST', { email, senha });
    currentDoctor = data.medico;
    showApp();
  } catch (err) {
    Swal.fire({
      title: 'Acesso negado',
      html:  '<p>Não encontrámos nenhuma conta com essas credenciais.<br><small>Verifica o email e a senha inseridos.</small></p>',
      icon:  'error',
      confirmButtonColor: '#ef4444',
      confirmButtonText:  'Tentar novamente'
    });
  }
}

async function logout() {
  const result = await Swal.fire({
    title: 'Terminar sessão?',
    html:  '<p>Tens a certeza que queres sair do sistema?</p>',
    icon:  'question',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor:  '#64748b',
    confirmButtonText:  '🚪 Sim, sair',
    cancelButtonText:   'Ficar',
    reverseButtons:     true
  });
  if (result.isConfirmed) {
    await api('api/auth.php?action=logout', 'POST');
    location.reload();
  }
}

/* ============================================================
   APP
   ============================================================ */
async function showApp() {
  document.getElementById('login-wrapper').classList.add('hidden');
  document.getElementById('app-wrapper').classList.remove('hidden');
  document.getElementById('doctor-name').textContent = `Dr. ${currentDoctor.nome}`;
  await loadAppointments();
  renderTab();
}

function showTab(tab) {
  ['calendar-tab','appointments-tab','patients-tab'].forEach(id =>
    document.getElementById(id).classList.add('hidden')
  );
  document.getElementById(tab + '-tab').classList.remove('hidden');
  currentTab = tab;
  renderTab();
}

function filterAppt(filter, e) {
  currentFilter = filter;
  document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
  e.target.classList.add('active');
  renderAppointments();
}

function loadExamOptions(specialty) {
  const select = document.getElementById('appt-type');
  select.innerHTML = '<option value="">Seleciona o exame</option>';
  exames[specialty].forEach(ex => {
    select.innerHTML += `<option value="${ex.value}">${ex.text}</option>`;
  });
}

function openModal(type) {
  document.getElementById('modal').classList.add('active');
  document.getElementById('appt-date').valueAsDate = new Date();
  const titles = { oftalmo:'Agendar Oftalmologia', odontologia:'Agendar Odontologia', cardiologia:'Agendar Cardiologia' };
  document.getElementById('modal-title').textContent = titles[type];
  loadExamOptions(type);
  clearErrors();
}

function closeModal() {
  document.getElementById('modal').classList.remove('active');
  document.querySelectorAll('#modal input, #modal textarea, #modal select').forEach(el => el.value = '');
  clearErrors();
}

async function loadAppointments() {
  try {
    allAppointments = await api('api/agendamentos.php?action=listar');
  } catch (e) {
    allAppointments = [];
  }
}

async function saveAppointment() {
  clearErrors();
  let valid = true;
  const nome    = document.getElementById('patient-name').value.trim();
  const telefone = document.getElementById('patient-phone').value.trim();
  const email   = document.getElementById('patient-email').value.trim().toLowerCase();
  const data    = document.getElementById('appt-date').value;
  const hora    = document.getElementById('appt-time').value;
  const tipo    = document.getElementById('appt-type').value;

  const today = new Date().toISOString().split('T')[0];
  if (data && data < today) { showError('appt-date-error', 'Não podes agendar para uma data passada'); valid = false; }
  if (!nome)                { showError('patient-name-error',  'Preenche o nome'); valid = false; }
  if (!telefone)            { showError('patient-phone-error', 'Preenche o telefone'); valid = false; }
  else if (!/^\d{9}$/.test(telefone)) { showError('patient-phone-error', 'Telefone deve ter 9 dígitos'); valid = false; }
  if (email && !emailRegex.test(email)) { showError('patient-email-error', 'Email inválido'); valid = false; }
  if (!tipo) { showError('appt-type-error', 'Escolhe o exame'); valid = false; }
  if (!data) { showError('appt-date-error', 'Escolhe a data'); valid = false; }
  if (!hora) { showError('appt-time-error', 'Escolhe a hora'); valid = false; }
  if (!valid) return;

  const result = await Swal.fire({
    title: 'Confirmar agendamento?',
    html: `
      <div style="background:#f8fafc;border-radius:10px;padding:16px;text-align:left;margin-top:8px;">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
          <span>👤</span><span style="color:#0f172a;font-weight:600;">${nome}</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
          <span>📅</span><span style="color:#475569;">${data} às <b>${hora}</b></span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          <span>📞</span><span style="color:#475569;">${telefone}</span>
        </div>
      </div>`,
    icon: 'question',
    showCancelButton:   true,
    confirmButtonColor: '#10b981',
    cancelButtonColor:  '#64748b',
    confirmButtonText:  '✅ Confirmar',
    cancelButtonText:   'Cancelar',
    reverseButtons:     true
  });

  if (!result.isConfirmed) return;

  try {
    const especialidade = getSpecialtyFromType(tipo);
    await api('api/agendamentos.php?action=criar', 'POST', {
      nome, telefone, email,
      data_nasc:     document.getElementById('patient-birth').value || null,
      especialidade,
      tipo_exame:    tipo,
      data_consulta: data,
      hora_consulta: hora,
      observacoes:   document.getElementById('notes').value
    });

    await loadAppointments();

    await Swal.fire({
      title: '✅ Agendamento confirmado!',
      html:  `<p>A consulta de <b>${nome}</b> foi registada para <b>${data}</b> às <b>${hora}</b>.</p>`,
      icon:  'success',
      confirmButtonColor: '#10b981',
      confirmButtonText:  'Ótimo!',
      timer: 3000,
      timerProgressBar: true
    });

    closeModal();
    renderTab();
  } catch (err) {
    Swal.fire({ title:'Erro', html:`<p>${err.message}</p>`, icon:'error', confirmButtonColor:'#ef4444' });
  }
}

function getSpecialtyFromType(type) {
  if (exames.oftalmo.some(e => e.value === type))     return 'oftalmo';
  if (exames.odontologia.some(e => e.value === type)) return 'odontologia';
  if (exames.cardiologia.some(e => e.value === type)) return 'cardiologia';
  return '';
}

/* ============================================================
   RENDER
   ============================================================ */
function renderCalendar() {
  const year  = currentDate.getFullYear();
  const month = currentDate.getMonth();
  document.getElementById('month-year').textContent =
    new Intl.DateTimeFormat('pt-BR', { month:'long', year:'numeric' }).format(currentDate);

  const firstDay    = new Date(year, month, 1).getDay();
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const grid        = document.getElementById('calendar-grid');
  grid.innerHTML    = '';

  ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'].forEach(d => {
    grid.innerHTML += `<div class="day-header">${d}</div>`;
  });
  for (let i = 0; i < firstDay; i++) grid.innerHTML += '<div></div>';

  for (let day = 1; day <= daysInMonth; day++) {
    const dateStr  = `${year}-${String(month+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
    const dayAppts = allAppointments.filter(a => a.data_consulta === dateStr);
    let html = `<div class="day"><strong>${day}</strong>`;
    dayAppts.forEach(a => {
      const cls = a.especialidade === 'oftalmo'     ? 'appt-oftalmo'     :
                  a.especialidade === 'odontologia' ? 'appt-odontologia' : 'appt-cardiologia';
      html += `<div class="appointment ${cls}">${a.hora_consulta.slice(0,5)} ${a.paciente_nome}</div>`;
    });
    html += '</div>';
    grid.innerHTML += html;
  }
  updateStats();
}

function renderAppointments() {
  const filtered = currentFilter === 'todos'
    ? allAppointments
    : allAppointments.filter(a => a.especialidade === currentFilter);

  const list = document.getElementById('appointments-list');
  if (filtered.length === 0) {
    list.innerHTML = '<p style="text-align:center; padding:40px; color:#64748b;">Nenhum agendamento</p>';
    return;
  }

  const sorted = [...filtered].sort((a, b) => a.data_consulta.localeCompare(b.data_consulta));
  list.innerHTML = sorted.map(a => {
    let area = '', areaClass = '', examText = '';
    for (let spec in exames) {
      const found = exames[spec].find(e => e.value === a.tipo_exame);
      if (found) { examText = found.text; break; }
    }
    if      (a.especialidade === 'oftalmo')     { area='Oftalmologia'; areaClass='badge-oftalmo'; }
    else if (a.especialidade === 'odontologia') { area='Odontologia';  areaClass='badge-odontologia'; }
    else                                        { area='Cardiologia';  areaClass='badge-cardiologia'; }

    return `
    <div class="list-item">
      <div>
        <strong>${a.paciente_nome}</strong>
        <span class="badge ${areaClass}" style="margin-left:8px;">${area}</span><br>
        <small style="display:block; margin-top:4px; color:#64748b;">
          Exame: ${examText}<br>
          Data: ${a.data_consulta} às ${a.hora_consulta.slice(0,5)} | Tel: ${a.paciente_telefone}
        </small>
      </div>
      <button class="btn-danger" style="padding:8px 16px;border-radius:8px;border:none;cursor:pointer;color:white;font-weight:600;"
              onclick="deleteAppointment(${a.id})">Cancelar</button>
    </div>`;
  }).join('');
}

async function renderPatients() {
  const busca = document.getElementById('search-patient').value;
  const list  = document.getElementById('patients-list');
  try {
    const patients = await api(`api/pacientes.php?action=listar&busca=${encodeURIComponent(busca)}`);
    if (patients.length === 0) {
      list.innerHTML = '<p style="text-align:center; padding:40px; color:#64748b;">Nenhum paciente</p>';
      return;
    }
    list.innerHTML = patients.map(p => `
      <div class="list-item">
        <div>
          <strong>${p.nome}</strong><br>
          <small>${p.telefone} | ${p.email || 'Sem email'}</small>
        </div>
        <div><small>${p.total_consultas} consultas</small></div>
      </div>
    `).join('');
  } catch (e) {
    list.innerHTML = '<p style="text-align:center; padding:20px; color:#ef4444;">Erro ao carregar pacientes</p>';
  }
}

async function deleteAppointment(id) {
  const result = await Swal.fire({
    title: 'Cancelar agendamento?',
    html:  '<p>Esta ação é <b style="color:#ef4444;">irreversível</b>.<br><small>O agendamento será removido permanentemente.</small></p>',
    icon:  'warning',
    showCancelButton:   true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor:  '#64748b',
    confirmButtonText:  '🗑️ Sim, cancelar',
    cancelButtonText:   'Voltar',
    reverseButtons:     true
  });

  if (!result.isConfirmed) return;

  try {
    await api(`api/agendamentos.php?action=cancelar&id=${id}`, 'DELETE');
    allAppointments = allAppointments.filter(a => a.id !== id);

    Swal.fire({
      title: 'Agendamento cancelado',
      html:  '<p>O agendamento foi removido do sistema.</p>',
      icon:  'success',
      timer: 2000,
      timerProgressBar: true,
      showConfirmButton: false
    });
    renderTab();
  } catch (err) {
    Swal.fire({ title:'Erro', html:`<p>${err.message}</p>`, icon:'error', confirmButtonColor:'#ef4444' });
  }
}

function renderTab() {
  if (currentTab === 'calendar')     renderCalendar();
  if (currentTab === 'appointments') renderAppointments();
  if (currentTab === 'patients')     renderPatients();
}

function changeMonth(dir) {
  currentDate.setMonth(currentDate.getMonth() + dir);
  renderCalendar();
}

async function updateStats() {
  try {
    const s = await api('api/agendamentos.php?action=stats');
    document.getElementById('stat-today').textContent       = s.hoje;
    document.getElementById('stat-oftalmo').textContent     = s.oftalmo;
    document.getElementById('stat-odontologia').textContent = s.odontologia;
    document.getElementById('stat-cardiologia').textContent = s.cardiologia;
  } catch(e) {}
}

/* ============================================================
   PERFIL
   ============================================================ */
async function openDoctorProfile() {
  const doc = currentDoctor;
  // Buscar stats do servidor
  let total = 0, patients = 0, hoje = 0;
  try {
    const s  = await api('api/agendamentos.php?action=stats');
    const pt = await api('api/pacientes.php?action=listar');
    hoje     = s.hoje;
    total    = allAppointments.length;
    patients = pt.length;
  } catch(e) {}

  document.getElementById('profile-name').textContent            = 'Dr. ' + doc.nome;
  document.getElementById('profile-email-banner').textContent    = doc.email;
  document.getElementById('profile-email').textContent           = doc.email;
  document.getElementById('profile-specialty').textContent       = doc.especialidade || '—';
  document.getElementById('profile-specialty-badge').textContent = doc.especialidade || '—';
  document.getElementById('pstat-total').textContent             = total;
  document.getElementById('pstat-patients').textContent          = patients;
  document.getElementById('pstat-today').textContent             = hoje;

  const avatarEl = document.getElementById('profile-avatar-display');
  if (doc.foto) {
    avatarEl.innerHTML = `<img src="${doc.foto}" alt="Foto">`;
  } else {
    avatarEl.textContent = '👨‍⚕️';
  }
  document.getElementById('profile-modal').classList.add('active');
}

async function uploadProfilePhoto(event) {
  const file = event.target.files[0];
  if (!file) return;
  if (file.size > 5 * 1024 * 1024) {
    Swal.fire({ title:'Arquivo muito grande', html:'<p>A foto deve ter no máximo <b>5MB</b>.</p>', icon:'error', confirmButtonColor:'#ef4444' });
    event.target.value = '';
    return;
  }

  const reader = new FileReader();
  reader.onload = function(e) {
    const img = new Image();
    img.onload = async function() {
      const canvas = document.createElement('canvas');
      const MAX = 300;
      let w = img.width, h = img.height;
      if (w > h) { if (w > MAX) { h = Math.round(h * MAX / w); w = MAX; } }
      else        { if (h > MAX) { w = Math.round(w * MAX / h); h = MAX; } }
      canvas.width = w; canvas.height = h;
      canvas.getContext('2d').drawImage(img, 0, 0, w, h);
      const compressed = canvas.toDataURL('image/jpeg', 0.82);

      try {
        const res = await api('api/auth.php?action=foto', 'POST', { foto: compressed });
        currentDoctor.foto = res.foto;

        const avatarEl = document.getElementById('profile-avatar-display');
        avatarEl.innerHTML = `<img src="${compressed}" alt="Foto" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
        event.target.value = '';
        Swal.fire({ title:'✅ Foto atualizada!', icon:'success', timer:1500, timerProgressBar:true, showConfirmButton:false });
      } catch(err) {
        Swal.fire({ title:'Erro ao guardar foto', html:`<p>${err.message}</p>`, icon:'error', confirmButtonColor:'#ef4444' });
      }
    };
    img.src = e.target.result;
  };
  reader.onerror = () => Swal.fire({ title:'Erro ao ler a imagem', html:'<p>Tenta novamente com outro arquivo.</p>', icon:'error', confirmButtonColor:'#ef4444' });
  reader.readAsDataURL(file);
}

function closeDoctorProfile() {
  document.getElementById('profile-modal').classList.remove('active');
}

// ── Arranque ─────────────────────────────────────────────────
if (currentDoctor) showApp();
</script>
</body>
</html>
