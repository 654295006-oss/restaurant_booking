// =====================================================
// BOOKING FLOW
// =====================================================
function openBookModal() {
  if (!S.cart.length) return;
  const name = document.getElementById('b-name').value.trim();
  const phone = document.getElementById('b-phone').value.trim();
  const date = document.getElementById('b-date').value;
  const time = document.getElementById('b-time').value;
  const persons = document.getElementById('b-persons').value;
  const note = document.getElementById('b-note').value;
  if (!name) { toast('กรุณาระบุชื่อผู้จอง','warn'); return; }
  if (!phone) { toast('กรุณาระบุเบอร์โทร','warn'); return; }
  if (!date) { toast('กรุณาเลือกวันที่จอง','warn'); return; }
  const dateLabel = document.getElementById('b-date-label').textContent;
  document.getElementById('modal-book-detail').innerHTML = `
    <div style="font-size:0.78rem;color:var(--muted);margin-bottom:3px">ที่นั่งที่เลือก</div>
    <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:8px">
      ${S.cart.map(id=>{const t=TIERS[S.seats[id].tier];return `<span style="padding:3px 8px;border-radius:4px;border:1px solid ${t.color};color:${t.color};font-size:0.75rem;font-weight:700">${id}</span>`;}).join('')}
    </div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">ชื่อผู้จอง</span><span>${name}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">เบอร์โทร</span><span>${phone}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">วันที่</span><span>${dateLabel}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">เวลา</span><span>${time}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">จำนวนคน</span><span>${persons} คน</span></div>
    ${note?`<div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">หมายเหตุ</span><span>${note}</span></div>`:''}
    <div style="padding:8px 10px;background:rgba(232,185,106,.1);border:1px solid rgba(232,185,106,.3);border-radius:6px;font-size:0.78rem;color:var(--warning);margin-top:4px">⏳ รอเจ้าของร้านอนุมัติ</div>
  `;
  const ps = document.getElementById('paid-section');
  if (S.bookingMode === 'paid') {
    ps.style.display = '';
    document.getElementById('pay-acct-name').textContent = S.account.name;
    document.getElementById('pay-acct-info').textContent = S.account.bank + ' · ' + S.account.number;
    drawQR('pay-qr-canvas', S.account.number);
    S.slipData = null;
    document.getElementById('slip-preview').style.display='none';
    document.getElementById('slip-placeholder').style.display='';
    document.getElementById('slip-input').value='';
    document.getElementById('btn-finalize').disabled = true;
  } else {
    ps.style.display = 'none';
    document.getElementById('btn-finalize').disabled = false;
  }
  openModal('modal-book');
}

function previewSlip(input) {
  if (!input.files[0]) return;
  const reader = new FileReader();
  reader.onload = e => {
    S.slipData = e.target.result;
    const img = document.getElementById('slip-preview');
    img.src = S.slipData; img.style.display='block';
    document.getElementById('slip-placeholder').style.display='none';
    document.getElementById('btn-finalize').disabled = false;
    toast('แนบสลิปสำเร็จ ✓');
  };
  reader.readAsDataURL(input.files[0]);
}

async function finalizeBooking() {
  if (S.bookingMode==='paid' && !S.slipData) { toast('กรุณาแนบสลิปก่อน','warn'); return; }
  const btn = document.getElementById('btn-finalize');
  btn.disabled = true; btn.textContent = '⏳ กำลังบันทึก…';

  const bookingData = {
    customer: document.getElementById('b-name').value.trim() || 'ผู้จอง',
    phone:    document.getElementById('b-phone').value.trim() || '-',
    date:     document.getElementById('b-date').value,
    dateLabel:document.getElementById('b-date-label').textContent,
    time:     document.getElementById('b-time').value,
    persons:  parseInt(document.getElementById('b-persons').value),
    note:     document.getElementById('b-note').value,
    seats:    [...S.cart],
    mode:     S.bookingMode,
    slip:     S.slipData,
  };

  try {
    const res = await api('create_booking', bookingData);
    const newId = res.id;
    S.bookings.unshift({...bookingData, id:newId, status:'pending', slip:S.slipData});
    S.cart.length = 0; S.slipData = null;
    reApplyCurrentDate();
    closeModal('modal-book');
    renderCart(); renderHistory(); renderAllBk(); updateBadges(); updateSeatStats(); updateFPStats(); updateHomeStats();
    toast(`ส่งคำขอจอง ${newId} · รอเจ้าของร้านอนุมัติ ⏳`);
  } catch(e) {
    toast('❌ บันทึกล้มเหลว: ' + e.message, 'warn');
  } finally {
    btn.disabled = false; btn.textContent = '✅ ส่งคำขอจอง';
  }
}

// =====================================================
// APPROVE
// =====================================================
function openApprove(id) {
  const b = S.bookings.find(x=>x.id===id); if (!b) return;
  document.getElementById('approve-detail').innerHTML = `
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">รหัส</span><strong style="color:var(--accent2)">${b.id}</strong></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">ลูกค้า</span><span>${b.customer}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">เบอร์โทร</span><span>${b.phone||'-'}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">วัน/เวลา</span><span>${b.dateLabel||b.date} ${b.time}</span></div>
    <div><span style="color:var(--muted);font-size:0.78rem">ที่นั่ง</span><br><div style="display:flex;flex-wrap:wrap;gap:4px;margin-top:4px">
      ${b.seats.map(sid=>{const t=TIERS[S.seats[sid]?.tier||'orange'];return `<span style="padding:2px 7px;border-radius:4px;border:1px solid ${t.color};color:${t.color};font-size:0.72rem;font-weight:700">${sid}</span>`;}).join('')}
    </div></div>
    <div style="padding:6px 10px;background:${b.mode==='paid'?'rgba(74,144,217,.1)':'rgba(76,175,130,.1)'};border:1px solid ${b.mode==='paid'?'rgba(74,144,217,.3)':'rgba(76,175,130,.3)'};border-radius:6px;font-size:0.78rem;color:${b.mode==='paid'?'var(--info)':'var(--success)'}">
      ${b.mode==='paid'?'💳 ชำระเงิน':'🆓 จองฟรี'}
    </div>
  `;
  const slipSec = document.getElementById('approve-slip-section');
  if (b.slip) { slipSec.style.display=''; document.getElementById('approve-slip-img').src=b.slip; }
  else slipSec.style.display='none';
  document.getElementById('btn-approve').onclick = ()=>doApprove(id);
  document.getElementById('btn-reject').onclick = ()=>doReject(id);
  openModal('modal-approve');
}

async function doApprove(id) {
  const b = S.bookings.find(x=>x.id===id); if (!b) return;
  try {
    await api('update_booking_status', {id, status:'confirmed'});
    b.status='confirmed';
    reApplyCurrentDate();
    closeModal('modal-approve');
    renderAllBk(); renderHistory(); updateBadges(); updateFPStats(); updateHomeStats(); updateSeatStats();
    toast(`อนุมัติ ${id} ✅`);
  } catch(e) {}
}

async function doReject(id) {
  const b = S.bookings.find(x=>x.id===id); if (!b) return;
  try {
    await api('update_booking_status', {id, status:'cancelled'});
    b.status='cancelled';
    reApplyCurrentDate();
    closeModal('modal-approve');
    renderAllBk(); renderHistory(); updateBadges(); updateFPStats(); updateSeatStats(); updateHomeStats();
    toast(`ปฏิเสธ ${id}`,'warn');
  } catch(e) {}
}

async function cancelBookingById(id) {
  const b = S.bookings.find(x=>x.id===id); if (!b||b.status==='cancelled') return;
  try {
    await api('update_booking_status', {id, status:'cancelled'});
    b.status='cancelled';
    reApplyCurrentDate();
    renderAllBk(); renderHistory(); updateBadges(); updateFPStats(); updateSeatStats(); updateHomeStats();
    toast(`ยกเลิก ${id} แล้ว`);
  } catch(e) {}
}
