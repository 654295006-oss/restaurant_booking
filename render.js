// =====================================================
// RENDER LISTS
// =====================================================
function renderHistory() {
  const el = document.getElementById('history-list');
  el.innerHTML = S.bookings.length ? S.bookings.map(b=>`
    <div class="bk-item">
      <div style="flex:1">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
          <span style="font-family:monospace;font-size:0.7rem;color:var(--accent2)">${b.id}</span>
          <span class="pill ${b.status}">${b.status==='confirmed'?'✅ ยืนยัน':b.status==='pending'?'⏳ รออนุมัติ':'❌ ยกเลิก'}</span>
          <span style="font-size:0.68rem;color:${b.mode==='paid'?'var(--info)':'var(--success)'};background:${b.mode==='paid'?'rgba(74,144,217,.12)':'rgba(76,175,130,.1)'};padding:2px 6px;border-radius:4px">${b.mode==='paid'?'💳':'🆓'}</span>
        </div>
        <div style="font-weight:600;font-size:0.9rem">${b.seats.join(', ')}</div>
        <div style="font-size:0.75rem;color:var(--muted);margin-top:2px">${b.date} · ${b.time} · ${b.persons} คน${b.note?' · '+b.note:''}</div>
      </div>
      <div style="display:flex;flex-direction:column;gap:5px;align-items:flex-end">
        ${b.slip?`<button class="btn btn-s btn-sm" onclick="viewSlipSrc('${b.id}')">🧾 สลิป</button>`:''}
        ${b.status!=='cancelled'?`<button class="btn btn-d btn-sm" onclick="cancelBookingById('${b.id}')">ยกเลิก</button>`:''}
      </div>
    </div>
  `).join('') : '<div style="text-align:center;color:var(--muted);padding:30px;font-size:0.85rem">ยังไม่มีประวัติการจอง</div>';
  // Profile stats
  document.getElementById('p-total-bk').textContent = S.bookings.length;
  document.getElementById('p-conf-bk').textContent = S.bookings.filter(b=>b.status==='confirmed').length;
  const ph = S.bookings.filter(b=>b.status==='pending').length;
  const bh = document.getElementById('badge-hist');
  if(bh){bh.textContent=ph;bh.style.display=ph?'':'none';}
}

function renderAllBk() {
  const search = (document.getElementById('bk-search')?.value||'').toLowerCase();
  const filter = document.getElementById('bk-filter')?.value||'';
  const ownerDate = document.getElementById('owner-date-hidden')?.value||'';
  const list = S.bookings.filter(b=>{
    if (filter && b.status!==filter) return false;
    if (search && !b.id.toLowerCase().includes(search) && !b.customer.toLowerCase().includes(search) && !(b.phone||'').includes(search)) return false;
    if (ownerDate && b.date!==ownerDate) return false;
    return true;
  });
  document.getElementById('all-bk-table').innerHTML = list.length ? list.map(b=>`
    <tr>
      <td style="font-family:monospace;color:var(--accent2)">${b.id}</td>
      <td>${b.customer}</td>
      <td style="font-size:0.78rem">${b.phone||'-'}</td>
      <td style="font-size:0.78rem">${b.dateLabel||b.date} ${b.time}</td>
      <td style="font-size:0.72rem">${b.seats.join(', ')}</td>
      <td style="text-align:center">${b.persons}</td>
      <td><span class="pill ${b.status}">${b.status==='confirmed'?'✅ ยืนยัน':b.status==='pending'?'⏳ รออนุมัติ':'❌ ยกเลิก'}</span></td>
      <td>${b.slip?`<button class="btn btn-s btn-sm" onclick="viewSlipSrc('${b.id}')">🧾 ดู</button>`:'-'}</td>
      <td style="white-space:nowrap">
        ${b.status==='pending'?`<button class="btn btn-g btn-sm" style="margin-right:4px" onclick="openApprove('${b.id}')">✅ อนุมัติ</button>`:''}
        ${b.status!=='cancelled'?`<button class="btn btn-d btn-sm" onclick="cancelBookingById('${b.id}')">ยกเลิก</button>`:''}
      </td>
    </tr>
  `).join('') : '<tr><td colspan="9" style="text-align:center;color:var(--muted);padding:24px">ไม่มีรายการ</td></tr>';
  updateBadges();
}

function viewSlipSrc(id) {
  const b = S.bookings.find(x=>x.id===id); if(!b?.slip) return;
  document.getElementById('slip-view-img').src=b.slip; openModal('modal-slip');
}

function renderMembers() {
  document.getElementById('member-table').innerHTML = `
    <tr>
      <td style="font-weight:600">${document.getElementById('p-fname')?.value||'สมชาย'} ${document.getElementById('p-lname')?.value||'ใจดี'}</td>
      <td>${document.getElementById('p-phone')?.value||'081-234-5678'}</td>
      <td style="color:var(--muted)">${document.getElementById('p-email')?.value||''}</td>
      <td style="text-align:center;color:var(--accent2)">${S.bookings.length}</td>
      <td><span class="pill confirmed">✅ ใช้งาน</span></td>
    </tr>`;
}
