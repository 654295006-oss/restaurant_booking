// =====================================================
// INIT
// =====================================================
async function init() {
  document.getElementById('today-label').textContent = new Date().toLocaleDateString('th-TH',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
  const todayISO = new Date().toISOString().split('T')[0];
  S.selectedDate = todayISO;
  document.getElementById('b-date').value = todayISO;
  const td = new Date(); const dow = ['อา','จ','อ','พ','พฤ','ศ','ส'][td.getDay()];
  const todayLabel = `วัน${dow}ที่ ${td.getDate()} ${THAI_MONTHS[td.getMonth()]} ${td.getFullYear()+543}`;
  document.getElementById('b-date-label').textContent = todayLabel;
  document.getElementById('b-date-display').style.borderColor='var(--accent)';
  const fpLbl = document.getElementById('fp-date-label');
  if (fpLbl) fpLbl.textContent = todayLabel;

  // ใส่โปรโมชันเริ่มต้นจาก promos_data.js (ก่อนโหลด DB)
  if (typeof PROMO_DATA !== 'undefined' && PROMO_DATA.length) {
    S.promos = PROMO_DATA;
  }

  buildAllSeats();

  // ── Build maps ก่อนเสมอ (ไม่รอ DB) ──
  const custInner = document.getElementById('cust-map-inner');
  custInner.innerHTML='';
  custInner.appendChild(buildMapHTML('customer'));
  populateMap('customer');

  const ownerInner = document.getElementById('owner-map-inner');
  ownerInner.innerHTML='';
  ownerInner.appendChild(buildMapHTML('owner'));
  populateMap('owner');

  updateHomeStats();
  updateSeatStats();
  updateFPStats();
  renderPromoSlider();
  renderPromoEdit();
  resetPromoTimer();
  drawQR('qr-canvas', S.account.number + ' ' + S.account.name);
  initDragScroll('cust-map-scroll');
  initDragScroll('owner-map-scroll');

  // ── โหลดข้อมูลจาก DB (XAMPP) — หลัง UI พร้อมแล้ว ──
  try {
    // 1. Settings
    const sRes = await api('get_settings');
    if (sRes.settings) {
      const st = sRes.settings;
      S.bookingMode    = st.booking_mode || 'free';
      S.account.name   = st.acct_name   || S.account.name;
      S.account.number = st.acct_number || S.account.number;
      S.account.bank   = st.acct_bank   || S.account.bank;
      ['acct-name','acct-number','acct-bank'].forEach(id => {
        const el = document.getElementById(id);
        if(el) el.value = st['acct_'+id.split('-')[1]] || '';
      });
      const ms = document.getElementById('mode-select');
      if (ms) { ms.value = S.bookingMode; previewMode(); }
      const banner = document.getElementById('booking-mode-banner');
      if (banner) {
        banner.style.background  = S.bookingMode==='paid'?'rgba(74,144,217,.1)':'rgba(76,175,130,.1)';
        banner.style.borderColor = S.bookingMode==='paid'?'rgba(74,144,217,.3)':'rgba(76,175,130,.3)';
        banner.style.color       = S.bookingMode==='paid'?'var(--info)':'var(--success)';
        banner.innerHTML = S.bookingMode==='paid'?'💳 <strong>โหมดชำระเงิน</strong>':'🆓 <strong>โหมดจองฟรี</strong>';
      }
    }
    // 2. Promos
    const pRes = await api('get_promos');
    if (pRes.promos?.length) {
      S.promos = pRes.promos;
      renderPromoSlider();
      renderPromoEdit();
    }
    // 3. Bookings + seat_closed วันนี้
    await loadDateData(todayISO);
    applyDateSeats(todayISO);
    rebuildCustomerMap();
    rebuildOwnerMap();
    updateHomeStats();
    updateSeatStats();
    updateFPStats();
  } catch(e) {
    console.warn('โหลดข้อมูลจาก DB ล้มเหลว (ใช้งานได้ปกติ แต่ไม่มีข้อมูล DB):', e.message);
  }
}

// โหลด bookings + seat_closed ของวันที่กำหนด แล้ว apply ลงผัง
async function loadDateData(dateISO) {
  try {
    const [bRes, scRes] = await Promise.all([
      fetch(API_URL + '?action=get_bookings&date=' + dateISO).then(r=>r.json()).catch(()=>({bookings:[]})),
      fetch(API_URL + '?action=get_seat_closed&date=' + dateISO).then(r=>r.json()).catch(()=>({closedSeats:{}}))
    ]);
    // Bookings — merge เข้า S.bookings (ไม่ซ้ำ)
    if (bRes.bookings) {
      bRes.bookings.forEach(b => {
        if (!S.bookings.find(x=>x.id===b.id)) {
          S.bookings.unshift({
            id: b.id, customer: b.customer, phone: b.phone,
            date: b.book_date, dateLabel: b.date_label,
            time: b.book_time, persons: b.persons, note: b.note||'',
            seats: b.seats, status: b.status,
            mode: b.mode, slip: b.slip||null,
          });
        }
      });
    }
    // Closed seats
    if (scRes.closedSeats) {
      const dc = closedByDate[dateISO] || {};
      Object.entries(scRes.closedSeats).forEach(([sid, val]) => { dc[sid] = val; });
      closedByDate[dateISO] = dc;
    }
  } catch(e) { console.warn('loadDateData error:', e); }
}

// =====================================================

init();
