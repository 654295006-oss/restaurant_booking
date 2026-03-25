// CUSTOMER CART — เลือกแนวตั้ง (โซนกลาง+โซนซ้าย) / แนวนอน (โซนอื่น)
// =====================================================

// Build lookup: seatId → { zone, row, col }
let SEAT_POS = null;
function buildSeatPos() {
  SEAT_POS = {};
  Object.entries(ZONE_SEAT_ORDER).forEach(([zone, rows]) => {
    rows.forEach((rowArr, rowIdx) => {
      rowArr.forEach((id, colIdx) => {
        if (id) SEAT_POS[id] = { zone, row: rowIdx, col: colIdx };
      });
    });
  });
}

// ตรวจว่า id ที่จะเลือกอยู่แนวถูกต้องกับ cart ที่เลือกไปแล้วหรือเปล่า
function isValidDirection(newId) {
  if (!S.cart.length) return true;
  if (!SEAT_POS) buildSeatPos();
  const np = SEAT_POS[newId]; if (!np) return true;

  for (const cid of S.cart) {
    const cp = SEAT_POS[cid]; if (!cp) continue;
    if (cp.zone !== np.zone) {
      toast('ไม่สามารถเลือกข้ามโซนได้', 'warn'); return false;
    }
  }

  const isCM = (np.zone === 'cm' || np.zone === 'lp');

  if (isCM) {
    const refCol = SEAT_POS[S.cart[0]].col;
    if (np.col !== refCol) {
      toast('โซนกลาง: เลือกแนวตั้งเท่านั้น (คอลัมน์เดียวกัน)', 'warn'); return false;
    }
    const rows = S.cart.map(id => SEAT_POS[id].row).sort((a,b)=>a-b);
    const minR = rows[0], maxR = rows[rows.length-1];
    if (np.row !== minR - 1 && np.row !== maxR + 1) {
      toast('โซนกลาง: ต้องเลือกโต๊ะที่ติดกันในแนวตั้ง', 'warn'); return false;
    }
  } else {
    const refRow = SEAT_POS[S.cart[0]].row;
    if (np.row !== refRow) {
      toast('โซนนี้: เลือกแนวนอนเท่านั้น (แถวเดียวกัน)', 'warn'); return false;
    }
    const cols = S.cart.map(id => SEAT_POS[id].col).sort((a,b)=>a-b);
    const minC = cols[0], maxC = cols[cols.length-1];
    if (np.col !== minC - 1 && np.col !== maxC + 1) {
      toast('โซนนี้: ต้องเลือกโต๊ะที่ติดกันในแนวนอน', 'warn'); return false;
    }
  }
  return true;
}

function toggleCart(id) {
  const s = S.seats[id];
  if (!s || s.taken || s.pending || s.closed) return;
  const idx = S.cart.indexOf(id);

  if (idx >= 0) {
    // deselect — อนุญาตเฉพาะที่นั่งหัวหรือท้าย
    if (!SEAT_POS) buildSeatPos();
    const np = SEAT_POS[id];
    if (np && S.cart.length > 1) {
      const isCM = (np.zone === 'cm' || np.zone === 'lp');
      if (isCM) {
        const rows = S.cart.map(i => SEAT_POS[i].row).sort((a,b)=>a-b);
        if (np.row !== rows[0] && np.row !== rows[rows.length-1]) {
          toast('ถอดได้เฉพาะที่นั่งหัวหรือท้ายเท่านั้น', 'warn'); return;
        }
      } else {
        const cols = S.cart.map(i => SEAT_POS[i].col).sort((a,b)=>a-b);
        if (np.col !== cols[0] && np.col !== cols[cols.length-1]) {
          toast('ถอดได้เฉพาะที่นั่งหัวหรือท้ายเท่านั้น', 'warn'); return;
        }
      }
    }
    S.cart.splice(idx, 1);
  } else {
    if (S.cart.length >= 6) { toast('เลือกได้สูงสุด 6 ที่นั่ง', 'warn'); return; }
    if (!isValidDirection(id)) return;
    S.cart.push(id);
  }

  // Rebuild map ทั้งหมดก่อน แล้วค่อย apply dim (DOM stable 100%)
  rebuildCustomerMap();
  // applyDimEffect() ถูกเรียกจาก rebuildCustomerMap() ต่อท้ายแล้ว
  renderCart();
}

// ── DIM: จางโต๊ะที่เลือกไม่ได้ — ใช้ inline style ตรง ๆ ไม่ใช้ class ──
// เรียกหลัง populateMap() เสมอ (DOM มี element ครบแล้ว)
function applyDimEffect() {
  if (!SEAT_POS) buildSeatPos();

  // query ทุก seat ผ่าน data-sid (ครอบคลุมทุก element ที่ map สร้าง)
  const allSeats = document.querySelectorAll('#cust-map-inner [data-sid]');

  // ถ้า cart ว่าง → reset ทั้งหมด
  if (!S.cart.length) {
    allSeats.forEach(el => {
      el.style.opacity = '';
      el.style.filter  = '';
      el.style.pointerEvents = '';
    });
    return;
  }

  const firstPos = SEAT_POS[S.cart[0]];
  if (!firstPos) {
    allSeats.forEach(el => {
      el.style.opacity = '';
      el.style.filter  = '';
      el.style.pointerEvents = '';
    });
    return;
  }

  const activeZone = firstPos.zone;
  const isCM       = (activeZone === 'cm' || activeZone === 'lp');
  const activeKey  = isCM ? firstPos.col : firstPos.row;

  allSeats.forEach(el => {
    const sid = el.dataset.sid;
    if (!sid || !SEAT_POS[sid]) return;
    if (SPEAKER_IDS.has(sid)) return;   // ลำโพง: opacity fix อยู่แล้ว ข้ามไป

    const pos = SEAT_POS[sid];

    const shouldDim =
      pos.zone !== activeZone ||                   // โซนอื่น → dim
      (isCM ? pos.col !== activeKey               // โซนกลาง/ซ้าย: ต่าง col → dim
            : pos.row !== activeKey);              // โซนอื่น: ต่าง row → dim

    if (shouldDim) {
      el.style.opacity       = '0.13';
      el.style.filter        = 'grayscale(0.8)';
      el.style.pointerEvents = 'none';
    } else {
      el.style.opacity       = '';
      el.style.filter        = '';
      el.style.pointerEvents = '';
    }
  });
}

function renderCart() {
  const cl = document.getElementById('cart-list');
  const ct = document.getElementById('cart-total');
  const btn = document.getElementById('btn-book');
  syncPersonsMax();
  if (!S.cart.length) {
    cl.innerHTML = '<span style="color:var(--muted)">ยังไม่ได้เลือกที่นั่ง</span>';
    ct.style.display='none'; btn.disabled=true;
    const inp = document.getElementById('b-persons');
    if(inp){inp.max=5;inp.value=1;}
    return;
  }
  const maxPerson = S.cart.length * 5;
  cl.innerHTML = S.cart.map(id => {
    const t = TIERS[S.seats[id].tier];
    return `<div style="display:flex;align-items:center;gap:7px;padding:5px 0;border-bottom:1px solid var(--border)">
      <span style="padding:2px 7px;border-radius:4px;background:${t.color}33;border:1px solid ${t.color};color:#fff;font-size:0.72rem;font-weight:700">${id}</span>
      <span style="font-size:0.75rem;color:var(--muted);flex:1">${S.bookingMode==='paid'?'ชำระเงิน':'ฟรี'}</span>
      <button onclick="toggleCart('${id}')" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:0.9rem;padding:2px">✕</button>
    </div>`;
  }).join('');
  cl.innerHTML += `<div style="margin-top:6px;padding:6px 8px;background:rgba(0,200,83,.1);border:1px solid rgba(0,200,83,.25);border-radius:6px;font-size:0.75rem;color:var(--success)">👥 รองรับสูงสุด <strong>${maxPerson} คน</strong> (${S.cart.length} ที่นั่ง × 5)</div>`;
  ct.style.display='flex';
  document.getElementById('cart-amt').textContent = S.bookingMode==='paid'?'(โอนเงิน)':'🆓 ฟรี';
  btn.disabled = false;
  updateSeatStats();
}

function updateSeatStats() {
  const all = Object.values(S.seats).filter(s=>!s.closed);
  document.getElementById('vs-total').textContent = all.length;
  document.getElementById('vs-avail').textContent = all.filter(s=>!s.taken&&!s.pending).length;
  document.getElementById('vs-taken').textContent = all.filter(s=>s.taken||s.pending).length;
}
