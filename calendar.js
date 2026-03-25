// FLOORPLAN CALENDAR (owner sees seat state by date)
// =====================================================
const FP_CAL = { year:0, month:0 };

function openFPCalModal() {
  const today = new Date(); today.setHours(0,0,0,0);
  FP_CAL.year  = today.getFullYear();
  FP_CAL.month = today.getMonth();
  FP_CAL.today = today;
  renderFPCal();
  openModal('modal-fp-cal');
}

function fpCalNav(dir) {
  FP_CAL.month += dir;
  if (FP_CAL.month > 11) { FP_CAL.month=0; FP_CAL.year++; }
  if (FP_CAL.month < 0)  { FP_CAL.month=11; FP_CAL.year--; }
  renderFPCal();
}

function renderFPCal() {
  const today = FP_CAL.today;
  const thYear = FP_CAL.year + 543;
  document.getElementById('fp-cal-month-label').textContent = THAI_MONTHS[FP_CAL.month] + ' ' + thYear;
  const grid = document.getElementById('fp-cal-grid');
  grid.innerHTML = '';
  const firstDay = new Date(FP_CAL.year, FP_CAL.month, 1).getDay();
  const offset = (firstDay + 6) % 7;
  const daysInMonth = new Date(FP_CAL.year, FP_CAL.month+1, 0).getDate();
  const currentSel = S.selectedDate;

  for (let i=0;i<offset;i++) { const e=document.createElement('div');e.style.height='36px';grid.appendChild(e); }
  for (let d=1;d<=daysInMonth;d++) {
    const iso = `${FP_CAL.year}-${String(FP_CAL.month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const isToday = new Date(FP_CAL.year,FP_CAL.month,d).getTime()===today.getTime();
    const isSelected = currentSel===iso;
    const cnt = S.bookings.filter(b=>b.date===iso&&b.status!=='cancelled').length;
    const btn = document.createElement('div');
    btn.style.cssText=`height:40px;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:8px;font-size:0.84rem;font-weight:${isToday||isSelected?'700':'400'};cursor:pointer;background:${isSelected?'#1a73e8':isToday?'rgba(26,115,232,.18)':'transparent'};transition:background .15s;`;
    btn.innerHTML=`<span style="color:${isSelected?'#fff':'var(--text)'}">${d}</span>${cnt?`<span style="font-size:0.5rem;color:${isSelected?'#fff':'var(--accent2)'};font-weight:700">${cnt}จอง</span>`:''}`;
    btn.onmouseover=()=>{ if(!isSelected) btn.style.background='rgba(26,115,232,.15)'; };
    btn.onmouseout=()=>{ if(!isSelected) btn.style.background=isToday?'rgba(26,115,232,.18)':'transparent'; };
    btn.onclick=()=>selectFPDate(FP_CAL.year,FP_CAL.month,d,iso);
    grid.appendChild(btn);
  }
}

function selectFPDate(y,m,d,iso) {
  const dow = THAI_DOW[new Date(y,m,d).getDay()];
  const label = `วัน${dow}ที่ ${d} ${THAI_MONTHS[m]} ${y+543}`;
  document.getElementById('fp-date-label').textContent = label;
  // switchDate updates S.selectedDate and rebuilds both maps
  switchDate(iso);
  // Also sync customer booking calendar
  document.getElementById('b-date').value = iso;
  document.getElementById('b-date-label').textContent = label;
  document.getElementById('b-date-display').style.borderColor='var(--accent)';
  closeModal('modal-fp-cal');
}

// =====================================================
