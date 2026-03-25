// =====================================================
// auth.js — ระบบ Login / Register ลูกค้า
// เพิ่ม <script src="auth.js"></script> หลัง init.js
// ข้อมูลเก็บใน localStorage (ไม่ต้องแก้ DB)
// =====================================================

const CUST_DB_KEY  = 'ko_cust_db_v1';   // { [phone]: custObj }
const CUST_SES_KEY = 'ko_cust_ses_v1';  // phone ที่ login อยู่

// ── LocalStorage helpers ──────────────────────────────
function getCustDB() {
  try { return JSON.parse(localStorage.getItem(CUST_DB_KEY) || '{}'); }
  catch(e) { return {}; }
}
function saveCustDB(db) {
  localStorage.setItem(CUST_DB_KEY, JSON.stringify(db));
}
function getCustSession() {
  return localStorage.getItem(CUST_SES_KEY) || null;
}
function setCustSession(phone) {
  if (phone) localStorage.setItem(CUST_SES_KEY, phone);
  else localStorage.removeItem(CUST_SES_KEY);
}
function getCurrentCust() {
  const phone = getCustSession();
  if (!phone) return null;
  return getCustDB()[phone] || null;
}

// ── Open modal (Login / Register) ────────────────────
function openCustAuthModal(tab = 'login') {
  ['cl-phone','cl-pass','cr-fname','cr-lname','cr-phone','cr-email','cr-pass','cr-pass2']
    .forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
  document.getElementById('cl-login-error').style.display = 'none';
  document.getElementById('cr-error').style.display       = 'none';
  switchAuthTab(tab);
  openModal('modal-cust-auth');
  setTimeout(() => {
    const f = document.getElementById(tab === 'login' ? 'cl-phone' : 'cr-fname');
    if (f) f.focus();
  }, 120);
}

function switchAuthTab(tab) {
  document.getElementById('auth-tab-login').classList.toggle('active', tab === 'login');
  document.getElementById('auth-tab-register').classList.toggle('active', tab === 'register');
  document.getElementById('auth-panel-login').style.display    = tab === 'login'    ? '' : 'none';
  document.getElementById('auth-panel-register').style.display = tab === 'register' ? '' : 'none';
  document.getElementById('cust-auth-title').textContent =
    tab === 'login' ? '🔑 เข้าสู่ระบบ' : '📝 สมัครสมาชิก';
}

function togglePassVis(inputId) {
  const inp = document.getElementById(inputId);
  inp.type = inp.type === 'password' ? 'text' : 'password';
}

// ── Login ─────────────────────────────────────────────
function doCustLogin() {
  const phone = document.getElementById('cl-phone').value.trim();
  const pass  = document.getElementById('cl-pass').value;
  const errEl = document.getElementById('cl-login-error');
  errEl.style.display = 'none';

  if (!phone || !pass) {
    errEl.textContent = '❌ กรุณากรอกเบอร์โทรและรหัสผ่าน';
    errEl.style.display = ''; return;
  }
  const db   = getCustDB();
  const cust = db[phone];
  if (!cust || cust.pass !== btoa(unescape(encodeURIComponent(pass)))) {
    errEl.textContent = '❌ เบอร์โทรหรือรหัสผ่านไม่ถูกต้อง';
    errEl.style.display = '';
    document.getElementById('cl-pass').value = '';
    return;
  }
  setCustSession(phone);
  closeModal('modal-cust-auth');
  onCustLogin(cust);
  toast(`ยินดีต้อนรับ ${cust.fname} ✓`, 'ok');
}

// ── Register ──────────────────────────────────────────
function doCustRegister() {
  const fname = document.getElementById('cr-fname').value.trim();
  const lname = document.getElementById('cr-lname').value.trim();
  const phone = document.getElementById('cr-phone').value.trim();
  const email = document.getElementById('cr-email').value.trim();
  const pass  = document.getElementById('cr-pass').value;
  const pass2 = document.getElementById('cr-pass2').value;

  if (!fname)                               { showCrErr('❌ กรุณากรอกชื่อ'); return; }
  if (!/^0[689]\d{8}$/.test(phone))        { showCrErr('❌ เบอร์โทรไม่ถูกต้อง (10 หลัก เริ่มต้น 06/08/09)'); return; }
  if (!pass || pass.length < 6)            { showCrErr('❌ รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร'); return; }
  if (pass !== pass2)                       { showCrErr('❌ รหัสผ่านไม่ตรงกัน'); return; }

  const db = getCustDB();
  if (db[phone]) { showCrErr('❌ เบอร์โทรนี้มีบัญชีอยู่แล้ว กรุณาเข้าสู่ระบบ'); return; }

  const cust = {
    fname, lname, phone, email,
    pass: btoa(unescape(encodeURIComponent(pass))),
    createdAt: new Date().toISOString()
  };
  db[phone] = cust;
  saveCustDB(db);
  setCustSession(phone);
  closeModal('modal-cust-auth');
  onCustLogin(cust);
  toast(`สมัครสมาชิกสำเร็จ ยินดีต้อนรับ ${fname} ✓`, 'ok');
}

function showCrErr(msg) {
  const el = document.getElementById('cr-error');
  el.textContent = msg; el.style.display = '';
}

// ── Logout ────────────────────────────────────────────
function doCustLogout() {
  setCustSession(null);
  closeModal('modal-cust-profile');
  onCustLogout();
  toast('ออกจากระบบแล้ว');
}

// ── Profile modal ─────────────────────────────────────
function openCustProfileModal() {
  const cust = getCurrentCust(); if (!cust) return;
  document.getElementById('cp-fname').value = cust.fname || '';
  document.getElementById('cp-lname').value = cust.lname || '';
  document.getElementById('cp-phone').value = cust.phone || '';
  document.getElementById('cp-email').value = cust.email || '';
  const full = (cust.fname + ' ' + (cust.lname || '')).trim();
  document.getElementById('cp-displayname').textContent = full;
  document.getElementById('cp-phone-display').textContent = cust.phone;
  document.getElementById('cp-avatar').textContent = (cust.fname[0] || '?').toUpperCase();
  openModal('modal-cust-profile');
}

function saveCustProfile() {
  const cust = getCurrentCust(); if (!cust) return;
  const fname = document.getElementById('cp-fname').value.trim();
  const lname = document.getElementById('cp-lname').value.trim();
  const email = document.getElementById('cp-email').value.trim();
  if (!fname) { toast('กรุณากรอกชื่อ', 'warn'); return; }
  const db = getCustDB();
  db[cust.phone] = { ...cust, fname, lname, email };
  saveCustDB(db);
  closeModal('modal-cust-profile');
  refreshCustUI(db[cust.phone]);
  toast('บันทึกข้อมูลแล้ว ✓', 'ok');
}

// ── UI state helpers ──────────────────────────────────
function onCustLogin(cust) {
  refreshCustUI(cust);
  // show booking content, hide gate
  const gate    = document.getElementById('booking-login-gate');
  const content = document.getElementById('booking-content');
  if (gate)    gate.style.display    = 'none';
  if (content) content.style.display = '';
}

function onCustLogout() {
  // topbar
  const badge   = document.getElementById('cust-topbar-badge');
  const loginBtn = document.getElementById('cust-login-btn');
  if (badge)    badge.style.display    = 'none';
  if (loginBtn) loginBtn.style.display = '';
  document.getElementById('uInitial').textContent = 'ส';

  // booking: show gate
  const gate    = document.getElementById('booking-login-gate');
  const content = document.getElementById('booking-content');
  if (gate)    gate.style.display    = '';
  if (content) content.style.display = 'none';

  // clear form fields
  const bname  = document.getElementById('b-name');
  const bphone = document.getElementById('b-phone');
  if (bname)  bname.value  = '';
  if (bphone) bphone.value = '';

  // sync profile page
  syncProfilePage(null);
}

function refreshCustUI(cust) {
  const full = (cust.fname + ' ' + (cust.lname || '')).trim();

  // topbar badge
  const badge   = document.getElementById('cust-topbar-badge');
  const loginBtn = document.getElementById('cust-login-btn');
  const nameEl  = document.getElementById('cust-topbar-name');
  if (badge)    badge.style.display    = '';
  if (loginBtn) loginBtn.style.display = 'none';
  if (nameEl)   nameEl.textContent     = cust.fname;
  document.getElementById('uInitial').textContent = (cust.fname[0] || 'ส').toUpperCase();

  // booking info bar
  const barName  = document.getElementById('b-cust-bar-name');
  const barPhone = document.getElementById('b-cust-bar-phone');
  if (barName)  barName.textContent  = full;
  if (barPhone) barPhone.textContent = cust.phone;

  // auto-fill booking form
  const bname  = document.getElementById('b-name');
  const bphone = document.getElementById('b-phone');
  if (bname)  bname.value  = full;
  if (bphone) bphone.value = cust.phone;

  // profile page
  syncProfilePage(cust);
}

function syncProfilePage(cust) {
  cust = cust || getCurrentCust();
  if (!cust) return;
  const full = (cust.fname + ' ' + (cust.lname || '')).trim();
  const fn = document.getElementById('p-fname');  if (fn) fn.value = cust.fname;
  const ln = document.getElementById('p-lname');  if (ln) ln.value = cust.lname || '';
  const ph = document.getElementById('p-phone');  if (ph) ph.value = cust.phone;
  const em = document.getElementById('p-email');  if (em) em.value = cust.email || '';
  const pd = document.getElementById('p-display'); if (pd) pd.textContent = full;
}

// ── Override saveProfile (qr_nav_utils.js) ───────────
// Wraps the existing saveProfile so edits on Profile page
// also persist to the customer DB.
const _origSaveProfile = (typeof saveProfile === 'function') ? saveProfile : null;
function saveProfile() {
  const fn = document.getElementById('p-fname')?.value.trim() || '';
  const ln = document.getElementById('p-lname')?.value.trim() || '';
  const em = document.getElementById('p-email')?.value.trim() || '';
  const cust = getCurrentCust();
  if (cust) {
    const db = getCustDB();
    db[cust.phone] = { ...cust, fname: fn, lname: ln, email: em };
    saveCustDB(db);
    refreshCustUI(db[cust.phone]);
  }
  // update display even if not logged in
  const pd = document.getElementById('p-display');
  if (pd) pd.textContent = fn + ' ' + ln;
  const ui = document.getElementById('uInitial');
  if (ui && S.role === 'customer') ui.textContent = fn[0] || 'ส';
  toast('บันทึกแล้ว ✓', 'ok');
}

// ── Render members page from custDB ──────────────────
// Override renderMembers in render.js
function renderMembers() {
  const db = getCustDB();
  const members = Object.values(db);
  const tbody = document.getElementById('member-table');
  if (!tbody) return;
  if (!members.length) {
    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--muted);padding:24px">ยังไม่มีสมาชิก</td></tr>';
    return;
  }
  tbody.innerHTML = members.map(m => {
    const full = (m.fname + ' ' + (m.lname || '')).trim();
    const bkCount = S.bookings.filter(b => b.phone === m.phone).length;
    return `<tr>
      <td style="font-weight:600">${full}</td>
      <td>${m.phone}</td>
      <td style="color:var(--muted);font-size:0.78rem">${m.email || '-'}</td>
      <td style="text-align:center;color:var(--gold2);font-weight:600">${bkCount}</td>
      <td><span class="pill confirmed">✅ ใช้งาน</span></td>
    </tr>`;
  }).join('');
}

// ── Boot: restore session on page load ───────────────
function bootCustAuth() {
  const cust = getCurrentCust();
  const gate    = document.getElementById('booking-login-gate');
  const content = document.getElementById('booking-content');
  const badge   = document.getElementById('cust-topbar-badge');
  const loginBtn = document.getElementById('cust-login-btn');

  if (cust) {
    if (badge)    badge.style.display    = '';
    if (loginBtn) loginBtn.style.display = 'none';
    if (gate)     gate.style.display     = 'none';
    if (content)  content.style.display  = '';
    refreshCustUI(cust);
  } else {
    if (badge)    badge.style.display    = 'none';
    if (loginBtn) loginBtn.style.display = '';
    if (gate)     gate.style.display     = '';
    if (content)  content.style.display  = 'none';
  }
}

// ── Wire window.onclick for auth modals ──────────────
// Appends to existing window.onclick (non-destructive)
(function() {
  const prev = window.onclick;
  window.onclick = function(e) {
    if (prev) prev(e);
    ['modal-cust-auth','modal-cust-profile'].forEach(id => {
      if (e.target === document.getElementById(id)) closeModal(id);
    });
  };
})();

// ── Auto-boot after DOM ready ─────────────────────────
// init.js calls init() which is async; we boot after it
// by deferring with a tiny timeout so init() finishes first.
window.addEventListener('DOMContentLoaded', () => {
  // Give init() time to run (it's async but called synchronously)
  setTimeout(bootCustAuth, 0);
});
