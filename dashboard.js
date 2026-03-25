// =====================================================
// HOME / DASHBOARD
// =====================================================
function updateHomeStats() {
  const all = Object.values(S.seats);
  document.getElementById('st-total').textContent = all.length;
  document.getElementById('st-avail').textContent = all.filter(s=>!s.closed&&!s.taken&&!s.pending).length;
  document.getElementById('st-today').textContent = S.bookings.filter(b=>b.status!=='cancelled').length;
  document.getElementById('st-mode').textContent = S.bookingMode==='paid'?'💰 จ่ายเงิน':'🆓 ฟรี';
  document.getElementById('st-mode-sub').textContent = S.bookingMode==='paid'?'โอนเงิน + สลิป':'ไม่มีค่าใช้จ่าย';

  const rec = document.getElementById('recent-bk');
  if (!rec) return;
  const recent = S.bookings.slice(0,5);
  rec.innerHTML = recent.length ? recent.map(b=>`
    <div style="display:flex;align-items:center;gap:10px;padding:7px 0;border-bottom:1px solid var(--border)">
      <span style="font-family:monospace;font-size:0.7rem;color:var(--accent2)">${b.id}</span>
      <span style="flex:1;font-size:0.82rem">${b.customer}</span>
      <span class="pill ${b.status}" style="font-size:0.65rem">${b.status==='confirmed'?'✅':b.status==='pending'?'⏳':'❌'}</span>
    </div>
  `).join('') : '<div style="color:var(--muted);font-size:0.82rem;padding:12px 0">ยังไม่มีการจอง</div>';
}

function updateBadges() {
  const pend = S.bookings.filter(b=>b.status==='pending').length;
  const pb = document.getElementById('badge-pending');
  if(pb){pb.textContent=pend;pb.style.display=pend?'':'none';}
  const pc = document.getElementById('pending-count');
  if(pc) pc.textContent=pend;
}
