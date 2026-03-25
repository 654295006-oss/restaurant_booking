// PER-DATE SEAT STATE
// Each booking date has its own taken/pending state
// S.seats always reflects S.selectedDate
// =====================================================

// closedByDate[dateISO][seatId] = true/false (per-date closed state)
const closedByDate = {};

function getClosedForDate(date) {
  if (!closedByDate[date]) closedByDate[date] = {};
  return closedByDate[date];
}

function applyDateSeats(date) {
  // Reset all seats to base state
  Object.values(S.seats).forEach(s => { s.taken = false; s.pending = false; s.closed = false; });
  // Apply closed seats for this date
  const dc = closedByDate[date] || {};
  Object.keys(dc).forEach(sid => { if (S.seats[sid]) S.seats[sid].closed = dc[sid] || false; });
  // Apply bookings for that date
  S.bookings.forEach(b => {
    if (b.date !== date) return;
    b.seats.forEach(sid => {
      if (!S.seats[sid]) return;
      if (b.status === 'pending')   { S.seats[sid].taken=true; S.seats[sid].pending=true; }
      if (b.status === 'confirmed') { S.seats[sid].taken=true; S.seats[sid].pending=false; }
    });
  });
}

async function switchDate(dateISO) {
  S.cart.length = 0;
  S.selectedDate = dateISO;
  await loadDateData(dateISO);
  applyDateSeats(dateISO);
  rebuildCustomerMap();
  rebuildOwnerMap();
  renderCart();
  updateSeatStats();
  updateFPStats();
}

// Override selectCalDate to also switch map
function selectCalDate(y, m, d) {
  const iso = `${y}-${String(m+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
  const thYear = y + 543;
  const dow = THAI_DOW[new Date(y,m,d).getDay()];
  const label = `วัน${dow}ที่ ${d} ${THAI_MONTHS[m]} ${thYear}`;
  document.getElementById('b-date').value = iso;
  document.getElementById('b-date-label').textContent = label;
  document.getElementById('b-date-display').style.borderColor = 'var(--accent)';
  switchDate(iso);
  closeModal('modal-cal');
}

// Re-apply date state after approve/reject/cancel
function reApplyCurrentDate() {
  applyDateSeats(S.selectedDate);
  rebuildCustomerMap();
  rebuildOwnerMap();
  updateSeatStats(); updateFPStats();
}

// =====================================================
// CONSECUTIVE SEAT PICKER (ต่อโต๊ะ)
// โซนกลาง (cm) = แนวตั้ง, โซนอื่น = แนวนอน
// =====================================================
// Precomputed neighbor lists (built once from ZONE_SEAT_ORDER)
let NEIGHBORS = null;

function buildNeighbors() {
  NEIGHBORS = {};
  Object.entries(ZONE_SEAT_ORDER).forEach(([zone, rows]) => {
    const isCM = zone === 'cm';
    if (isCM) {
      // vertical neighbors: same column index across rows
      const cols = rows[0].length; // max cols
      for (let col = 0; col < cols; col++) {
        for (let row = 0; row < rows.length; row++) {
          const id = rows[row]?.[col]; if (!id || !S.seats[id]) continue;
          if (!NEIGHBORS[id]) NEIGHBORS[id] = [];
          // neighbor above
          for (let r2 = row-1; r2 >= 0; r2--) {
            const nb = rows[r2]?.[col]; if (nb && S.seats[nb]) { NEIGHBORS[id].push(nb); break; }
          }
          // neighbor below
          for (let r2 = row+1; r2 < rows.length; r2++) {
            const nb = rows[r2]?.[col]; if (nb && S.seats[nb]) { NEIGHBORS[id].push(nb); break; }
          }
        }
      }
    } else {
      // horizontal neighbors: same row
      rows.forEach(row => {
        for (let i = 0; i < row.length; i++) {
          const id = row[i]; if (!id || !S.seats[id]) continue;
          if (!NEIGHBORS[id]) NEIGHBORS[id] = [];
          if (i > 0 && row[i-1] && S.seats[row[i-1]]) NEIGHBORS[id].push(row[i-1]);
          if (i < row.length-1 && row[i+1] && S.seats[row[i+1]]) NEIGHBORS[id].push(row[i+1]);
        }
      });
    }
  });
}

function pickConsecutive() {
  if (!S.cart.length) { toast('กรุณาเลือกที่นั่งอย่างน้อย 1 ที่ก่อน','warn'); return; }
  if (!NEIGHBORS) buildNeighbors();
  const maxSeats = 6;
  if (S.cart.length >= maxSeats) { toast('เลือกครบ 6 ที่นั่งแล้ว','warn'); return; }

  // Find a free neighbor of any currently selected seat
  const tried = new Set(S.cart);
  let added = false;
  for (const id of S.cart) {
    const nbs = NEIGHBORS[id] || [];
    for (const nb of nbs) {
      if (tried.has(nb)) continue;
      const s = S.seats[nb];
      if (!s || s.taken || s.pending || s.closed || SPEAKER_IDS.has(nb)) continue;
      S.cart.push(nb);
      added = true;
      break;
    }
    if (added) break;
  }

  if (added) {
    rebuildCustomerMap();
    renderCart();
    toast(`เพิ่มที่นั่งต่อโต๊ะ: ${S.cart[S.cart.length-1]} ✓`);
  } else {
    toast('ไม่มีที่นั่งต่อกันที่ว่างอยู่','warn');
  }
}

// =====================================================
// OWNER CALENDAR (date filter for bookings)
// =====================================================
const OWNER_CAL = { year:0, month:0 };

function openOwnerCalModal() {
  const today = new Date(); today.setHours(0,0,0,0);
  OWNER_CAL.year  = today.getFullYear();
  OWNER_CAL.month = today.getMonth();
  OWNER_CAL.today = today;
  renderOwnerCal();
  openModal('modal-owner-cal');
}

function ownerCalNav(dir) {
  OWNER_CAL.month += dir;
  if (OWNER_CAL.month > 11) { OWNER_CAL.month=0; OWNER_CAL.year++; }
  if (OWNER_CAL.month < 0)  { OWNER_CAL.month=11; OWNER_CAL.year--; }
  renderOwnerCal();
}

function renderOwnerCal() {
  const today = OWNER_CAL.today;
  const thYear = OWNER_CAL.year + 543;
  document.getElementById('owner-cal-month-label').textContent = THAI_MONTHS[OWNER_CAL.month] + ' ' + thYear;

  const grid = document.getElementById('owner-cal-grid');
  grid.innerHTML = '';
  const firstDay = new Date(OWNER_CAL.year, OWNER_CAL.month, 1).getDay();
  const offset = (firstDay + 6) % 7;
  const daysInMonth = new Date(OWNER_CAL.year, OWNER_CAL.month+1, 0).getDate();
  const currentSel = document.getElementById('owner-date-hidden')?.value||'';

  for (let i=0;i<offset;i++) { const e=document.createElement('div');e.style.height='36px';grid.appendChild(e); }
  for (let d=1;d<=daysInMonth;d++) {
    const iso = `${OWNER_CAL.year}-${String(OWNER_CAL.month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const isToday = new Date(OWNER_CAL.year,OWNER_CAL.month,d).getTime()===today.getTime();
    const isSelected = currentSel===iso;
    // Count bookings on this date
    const cnt = S.bookings.filter(b=>b.date===iso&&b.status!=='cancelled').length;
    const btn = document.createElement('div');
    btn.style.cssText=`height:36px;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:8px;font-size:0.82rem;font-weight:${isToday||isSelected?'700':'400'};cursor:pointer;background:${isSelected?'#1a73e8':isToday?'rgba(26,115,232,.18)':'transparent'};position:relative;transition:background .15s;`;
    btn.innerHTML = `<span>${d}</span>${cnt?`<span style="font-size:0.5rem;color:${isSelected?'#fff':'var(--accent2)'};font-weight:700">${cnt}จอง</span>`:''}`;
    btn.onmouseover=()=>{ if(!isSelected) btn.style.background='rgba(26,115,232,.15)'; };
    btn.onmouseout=()=>{ if(!isSelected) btn.style.background=isToday?'rgba(26,115,232,.18)':'transparent'; };
    btn.onclick=()=>selectOwnerDate(OWNER_CAL.year,OWNER_CAL.month,d,iso);
    grid.appendChild(btn);
  }
}

function selectOwnerDate(y,m,d,iso) {
  const thYear = y+543;
  const dow = THAI_DOW[new Date(y,m,d).getDay()];
  const label = `วัน${dow}ที่ ${d} ${THAI_MONTHS[m]} ${thYear}`;
  document.getElementById('owner-date-hidden').value = iso;
  document.getElementById('owner-date-label').textContent = label;
  document.getElementById('owner-date-display').style.borderColor='var(--accent)';
  closeModal('modal-owner-cal');
  renderAllBk();
}

function clearOwnerDateFilter() {
  document.getElementById('owner-date-hidden').value='';
  document.getElementById('owner-date-label').textContent='ทุกวัน';
  document.getElementById('owner-date-display').style.borderColor='var(--border)';
  renderAllBk();
}

// =====================================================
// CALENDAR — เลือกวันจอง (วันนี้ถึง +10 วัน)
// =====================================================
const CAL = { year:0, month:0 };
const THAI_MONTHS = ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'];
const THAI_DOW   = ['อา','จ','อ','พ','พฤ','ศ','ส'];

function openCalModal() {
  const today = new Date(); today.setHours(0,0,0,0);
  CAL.year  = today.getFullYear();
  CAL.month = today.getMonth();
  CAL.today = today;
  renderCal();
  document.getElementById('cal-header').textContent = 'เลือกวันที่จอง';
  openModal('modal-cal');
}

function calNav(dir) {
  CAL.month += dir;
  if (CAL.month > 11) { CAL.month = 0; CAL.year++; }
  if (CAL.month < 0)  { CAL.month = 11; CAL.year--; }
  renderCal();
}

function renderCal() {
  const today = CAL.today;
  const maxDate = new Date(today); maxDate.setDate(today.getDate()+10);

  // Convert to Thai Buddhist Era year for display
  const thYear = CAL.year + 543;
  document.getElementById('cal-month-label').textContent = THAI_MONTHS[CAL.month] + ' ' + thYear;

  const grid = document.getElementById('cal-grid');
  grid.innerHTML = '';

  // First day of month (0=Sun)
  const firstDay = new Date(CAL.year, CAL.month, 1).getDay();
  // Monday-first: offset = (firstDay+6)%7
  const offset = (firstDay + 6) % 7;
  const daysInMonth = new Date(CAL.year, CAL.month+1, 0).getDate();

  // Empty cells before first day
  for (let i = 0; i < offset; i++) {
    const empty = document.createElement('div');
    empty.style.cssText = 'height:36px;';
    grid.appendChild(empty);
  }

  for (let d = 1; d <= daysInMonth; d++) {
    const thisDate = new Date(CAL.year, CAL.month, d);
    const isToday  = thisDate.getTime() === today.getTime();
    const inRange  = thisDate >= today && thisDate <= maxDate;
    const isPast   = thisDate < today;
    const isFuture = thisDate > maxDate;

    // Check if this date is currently selected
    const iso = `${CAL.year}-${String(CAL.month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const isSelected = document.getElementById('b-date').value === iso;

    const btn = document.createElement('div');
    btn.textContent = d;
    btn.style.cssText = `height:36px;display:flex;align-items:center;justify-content:center;border-radius:50%;font-size:0.88rem;font-weight:${isToday||isSelected?'700':'400'};cursor:${inRange?'pointer':'default'};color:${isPast||isFuture?'#555':'var(--text)'};background:${isSelected?'#1a73e8':isToday&&!isSelected?'rgba(26,115,232,.18)':'transparent'};transition:background .15s;`;
    if (inRange) {
      btn.onmouseover = ()=>{ if(!isSelected) btn.style.background='rgba(26,115,232,.15)'; };
      btn.onmouseout  = ()=>{ if(!isSelected) btn.style.background='transparent'; };
      btn.onclick = ()=> selectCalDate(CAL.year, CAL.month, d);
    }
    grid.appendChild(btn);
  }
}

// =====================================================
