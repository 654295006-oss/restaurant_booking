// =====================================================
// OWNER: SEAT ACTION MODAL
// =====================================================
function openSeatAction(id) {
  const s = S.seats[id];
  const t = TIERS[s.tier];
  document.getElementById('seat-action-title').textContent = `จัดการที่นั่ง ${id}`;
  document.getElementById('seat-action-body').innerHTML = `
    <div style="display:flex;align-items:center;gap:10px">
      <span style="padding:4px 12px;border-radius:6px;background:${t.color}22;border:1px solid ${t.color};color:${t.color};font-size:0.85rem;font-weight:700">${id}</span>
      <span class="pill ${s.closed?'cancelled':s.pending?'pending':s.taken?'cancelled':'confirmed'}">
        ${s.closed?'🚫 ปิดอยู่':s.pending?'⏳ รออนุมัติ':s.taken?'🔴 จองแล้ว':'🟢 ว่าง'}
      </span>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:0.82rem"><span style="color:var(--muted)">Zone</span><span>${ZONES[s.zone]?.label||s.zone}</span></div>
    <div style="display:flex;justify-content:space-between;font-size:0.82rem"><span style="color:var(--muted)">Tier</span><span style="color:${t.color};font-weight:600">${s.tier.toUpperCase()}</span></div>
  `;
  const btns = document.getElementById('seat-action-btns');
  btns.innerHTML = '';
  const closeBtn = document.createElement('button');
  closeBtn.className = 'btn btn-s btn-sm';
  closeBtn.textContent = 'ปิด';
  closeBtn.onclick = () => closeModal('modal-seat-action');
  btns.appendChild(closeBtn);

  if (s.closed) {
    const openBtn = document.createElement('button');
    openBtn.className = 'btn btn-g';
    openBtn.textContent = '✅ เปิดที่นั่งนี้';
    openBtn.onclick = () => setSeatClosed(id, false);
    btns.appendChild(openBtn);
  } else {
    const closeZBtn = document.createElement('button');
    closeZBtn.className = 'btn btn-d';
    closeZBtn.textContent = '🚫 ปิดที่นั่งนี้';
    closeZBtn.onclick = () => setSeatClosed(id, true);
    btns.appendChild(closeZBtn);
  }
  openModal('modal-seat-action');
}

async function setSeatClosed(id, closed) {
  if (!S.selectedDate) { toast('กรุณาเลือกวันที่ก่อน', 'warn'); return; }
  const dc = getClosedForDate(S.selectedDate);
  dc[id] = closed;
  S.seats[id].closed = closed;
  if (closed && S.cart.includes(id)) { S.cart.splice(S.cart.indexOf(id), 1); renderCart(); }
  rebuildCustomerMap();
  refreshOwnerSeatEl(id);
  updateFPStats(); updateSeatStats();
  closeModal('modal-seat-action');
  toast(closed ? `ปิดที่นั่ง ${id} (${S.selectedDate}) แล้ว` : `เปิดที่นั่ง ${id} (${S.selectedDate}) แล้ว ✓`);
  // Sync DB
  try {
    await api('set_seat_closed', {date: S.selectedDate, seatId: id, closed: closed ? 1 : 0});
  } catch(e) {
    toast('⚠️ บันทึกลง DB ล้มเหลว: ' + e.message, 'warn');
  }
}

// =====================================================
// OWNER: ZONE MANAGER MODAL
// =====================================================
function openZoneModal() {
  const list = document.getElementById('zone-list');
  list.innerHTML = Object.entries(ZONES).map(([key,z]) => {
    const total = z.ids.length;
    const closed = z.ids.filter(id=>S.seats[id]?.closed).length;
    const allClosed = closed === total && total > 0;
    return `
    <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--surface2);border:1px solid var(--border);border-radius:8px">
      <div style="flex:1">
        <div style="font-weight:600;font-size:0.85rem">${z.label}</div>
        <div style="font-size:0.72rem;color:var(--muted);margin-top:2px">ที่นั่ง ${total} ที่ · ปิดอยู่ ${closed} ที่</div>
      </div>
      <div style="display:flex;gap:6px">
        <button class="btn btn-g btn-sm" onclick="setZoneClosed('${key}',false)" ${!allClosed?'style="opacity:.5"':''}>✅ เปิด Zone</button>
        <button class="btn btn-d btn-sm" onclick="setZoneClosed('${key}',true)" ${allClosed?'style="opacity:.5"':''}>🚫 ปิด Zone</button>
      </div>
    </div>`;
  }).join('');
  openModal('modal-zone');
}

async function setZoneClosed(zone, closed) {
  if (!S.selectedDate) { toast('กรุณาเลือกวันที่ก่อน', 'warn'); return; }
  const dc = getClosedForDate(S.selectedDate);
  ZONES[zone].ids.forEach(id => {
    dc[id] = closed;
    S.seats[id].closed = closed;
    if (closed && S.cart.includes(id)) S.cart.splice(S.cart.indexOf(id), 1);
  });
  renderCart();
  rebuildCustomerMap();
  rebuildOwnerMap();
  updateFPStats(); updateSeatStats();
  openZoneModal();
  toast(closed ? `ปิด Zone ${ZONES[zone].label} (${S.selectedDate}) แล้ว` : `เปิด Zone ${ZONES[zone].label} (${S.selectedDate}) แล้ว ✓`);
  // Sync DB
  try {
    await api('set_zone_closed', {date: S.selectedDate, seatIds: ZONES[zone].ids, closed: closed ? 1 : 0});
  } catch(e) {
    toast('⚠️ บันทึก Zone ลง DB ล้มเหลว: ' + e.message, 'warn');
  }
}

function updateFPStats() {
  const all = Object.values(S.seats);
  document.getElementById('fp-open').textContent = all.filter(s=>!s.closed&&!s.taken).length;
  document.getElementById('fp-taken').textContent = all.filter(s=>s.taken||s.pending).length;
  document.getElementById('fp-closed').textContent = all.filter(s=>s.closed).length;
}
