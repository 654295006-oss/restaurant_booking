// MAP BUILDER — layout ตรงตามภาพ พร้อมกรอบโซน
// =====================================================
function buildMapHTML(mode) {
  const wrap = document.createElement('div');
  wrap.style.cssText = 'min-width:1120px;width:max-content;user-select:none;';

  wrap.innerHTML = `
  <!-- ROW 0: ห้องน้ำ+KO | เวที+VVIP | BAR 1-6+BAR col -->
  <div style="display:flex;display:flex;justify-content:center;align-items:flex-start;gap:30px;margin-bottom:12px">

    <!-- ซ้าย: ห้องน้ำ + KO กรอบชมพู -->
    <div style="flex-shrink:0;display:flex;flex-direction:column;gap:6px">
      <div style="background:#111;border:2px solid #444;border-radius:8px;padding:10px 22px;text-align:center;font-size:0.82rem;font-weight:700;color:#ccc">🚻 ห้องน้ำ</div>
      <div style="border:2px solid #e91e8c;border-radius:10px;padding:8px 10px;background:rgba(233,30,140,.06)">
        <div style="font-size:0.58rem;color:#e91e8c;font-weight:800;margin-bottom:4px">โซนหลังลำโพง</div>
        <div id="${mode}-z-ko" class="zone-wrap" data-zone="ko" style="display:flex;flex-direction:column;gap:3px"></div>
      </div>
    </div>

    <!-- กลาง: กรอบชมพูอ่อนครอบเวที -->
    <div style="display:flex;justify-content:center">
      <div style="border:2px solid #f48fb1;border-radius:12px;padding:10px 20px;background:rgba(244,143,177,.04);display:flex;flex-direction:column;align-items:center;gap:8px">
        <div style="background:#4caf50;border-radius:14px;padding:24px 90px;font-size:1.5rem;font-weight:900;color:#fff;box-shadow:0 4px 18px rgba(76,175,80,.5)">เวที</div>
        <div id="${mode}-z-vvip" class="zone-wrap" data-zone="vvip" style="display:flex;gap:5px;align-items:center"></div>
      </div>
    </div>

    <!-- ขวา: กรอบชมพูอ่อน BAR 1-6 + BAR column เหลือง -->
    <div style="flex-shrink:0;display:flex;gap:5px;align-items:stretch">
      <div style="border:2px solid #f48fb1;border-radius:10px;padding:8px 10px;background:rgba(244,143,177,.04)">
        <div style="font-size:0.56rem;color:#e53935;font-weight:800;text-align:center;margin-bottom:4px">โซนหน้า BAR</div>
        <div id="${mode}-z-barr" class="zone-wrap" data-zone="barr" style="display:flex;flex-direction:column;gap:3px"></div>
      </div>
      <div style="writing-mode:vertical-rl;transform:rotate(180deg);background:#ffc400;border-radius:8px;padding:16px 7px;color:#000;font-size:0.78rem;font-weight:900;letter-spacing:.15em;display:flex;align-items:center;justify-content:center">BAR</div>
    </div>

  </div>

  <!-- ROW 1: BAR col + โซนBAR ใหม่ (ส้ม) | โซนซ้าย (ม่วง) | โซนกลาง (เขียว) | โซนใหม่ (ฟ้า) -->
  <div style="display:flex;gap:12px;align-items:flex-start">

    <!-- BAR col เหลือง + โซนBAR ใหม่ กรอบส้ม -->
    <div style="flex-shrink:0;display:flex;gap:5px;align-items:stretch">
      <div style="writing-mode:vertical-rl;transform:rotate(180deg);background:#ffc400;border-radius:8px;padding:16px 7px;color:#000;font-size:0.78rem;font-weight:900;letter-spacing:.15em;display:flex;align-items:center;justify-content:center">BAR</div>
      <div style="border:2px solid #ff6d00;border-radius:10px;padding:7px 9px;background:rgba(255,109,0,.05)">
        <div style="font-size:0.56rem;color:#ff6d00;font-weight:800;margin-bottom:4px">โซนBAR ใหม่</div>
        <div id="${mode}-z-lf" class="zone-wrap" data-zone="lf" style="display:flex;flex-direction:column;gap:3px"></div>
      </div>
    </div>

    <!-- โซนซ้าย กรอบม่วง -->
    <div style="flex-shrink:0">
      <div style="border:2px solid #651fff;border-radius:10px;padding:7px 9px;background:rgba(101,31,255,.05)">
        <div style="font-size:0.56rem;color:#9c6dff;font-weight:800;margin-bottom:4px">โซนซ้าย</div>
        <div id="${mode}-z-lp" class="zone-wrap" data-zone="lp" style="display:flex;flex-direction:column;gap:3px"></div>
      </div>
    </div>

    <!-- โซนกลาง กรอบเขียว -->
    <div style="flex:1;min-width:260px">
      <div style="border:2px solid #00c853;border-radius:10px;padding:7px 9px;background:rgba(0,200,83,.05)">
        <div style="font-size:0.56rem;color:#00c853;font-weight:800;margin-bottom:4px">โซนกลาง</div>
        <div id="${mode}-z-cm" class="zone-wrap" data-zone="cm" style="display:flex;flex-direction:column;gap:3px"></div>
      </div>
    </div>

    <!-- โซนใหม่ P+F+L กรอบฟ้า -->
    <div style="flex-shrink:0">
      <div style="border:2px solid #00b8d4;border-radius:10px;padding:7px 9px;background:rgba(0,184,212,.05)">
        <div style="font-size:0.56rem;color:#00b8d4;font-weight:800;margin-bottom:4px">โซนใหม่</div>
        <div id="${mode}-z-p" class="zone-wrap" data-zone="p" style="display:flex;flex-direction:column;gap:3px"></div>
        <div style="border-top:1px solid rgba(0,184,212,.25);padding-top:4px;margin-top:5px">
          <div id="${mode}-z-f" class="zone-wrap" data-zone="f" style="display:flex;gap:3px"></div>
        </div>
        <div style="border-top:1px solid rgba(0,184,212,.25);padding-top:4px;margin-top:4px">
          <div id="${mode}-z-l" class="zone-wrap" data-zone="l" style="display:flex;gap:3px"></div>
        </div>
      </div>
    </div>

  </div>

  <!-- ROW 2: WALK IN กรอบน้ำเงิน -->
  <div style="display:flex;gap:12px;margin-top:12px">
    <!-- WALK IN ซ้าย -->
    <div style="border:2px solid #42a5f5;border-radius:10px;padding:6px 9px;background:rgba(21,101,192,.07)">
      <div style="font-size:0.55rem;color:#90caf9;font-weight:700;margin-bottom:4px">โซน WALK IN</div>
      <div id="${mode}-z-wia" class="zone-wrap" data-zone="wia" style="display:flex;gap:3px;margin-bottom:4px"></div>
      <div id="${mode}-z-wid" class="zone-wrap" data-zone="wid" style="display:flex;gap:3px"></div>
    </div>
    <!-- WALK IN กลาง -->
    <div style="border:2px solid #42a5f5;border-radius:10px;padding:6px 9px;background:rgba(21,101,192,.07)">
      <div style="font-size:0.55rem;color:#90caf9;font-weight:700;margin-bottom:4px">โซน WALK IN</div>
      <div id="${mode}-z-wib" class="zone-wrap" data-zone="wib" style="display:flex;gap:3px;margin-bottom:4px"></div>
      <div id="${mode}-z-wie" class="zone-wrap" data-zone="wie" style="display:flex;gap:3px"></div>
    </div>
  </div>

  <div style="text-align:center;margin-top:10px;font-size:0.75rem;color:var(--accent2);font-weight:700;letter-spacing:.12em">▼ ทางเข้า ▼</div>
  `;
  return wrap;
}

// =====================================================
// POPULATE SEATS INTO MAP
// =====================================================
const SPEAKER_IDS = new Set(['LP_KO','LP_L','LP_R','LP_R2','BAR_V']);

const ZONE_SEAT_ORDER = {
  ko: [
    ['C5','C6','C7'],
    ['sC4','LP_KO','C4'],
  ],
  lf: [
    ['ก.4','ก.3','ก.2','ก.1'],
    ['ก.5','ก.6','ก.7','ก.8'],
    ['ก.14','ก.12','ก.11','ก.10','ก.9'],
  ],
  lp: [
    ['N59','N51','N50'],
    ['N52','N49'],
    ['N58','N53','N48'],
    ['N57','N54','N47'],
    ['N56','N55','N46'],
    ['s55','s46'],
  ],
  vvip: [['LP_L','LP_R','s1','s2','LP_R2']],
  cm: [
    ['CM41','CM40','CM31','CM30','CM21','CM20','CR10'],
    ['CM42','CM39','CM32','CM29','CM22','CM19','CR11'],
    ['CM43','CM38','CM33','CM28','CM23','CM18','CR12'],
    ['CM44','CM37','CM34','CM27','CM24','CM17'],
    ['CM45','CM36','CM35','CM26','CM25','CM16','CR14'],
    ['sCM45','sCM36','sCM35','sCM26','sCM25','CM15'],
  ],
  barr: [
    ['BR1','BR2'],
    ['BR3','BR4'],
    ['BR5','BR6'],
  ],
  p: [
    ['P1','P8','P9','P17','P18','P25','P26','P33'],
    ['P2','P7','P10','P16','P19','P24','P27','P32'],
    ['P3','P6','P11','P15','P20','P23','P28','P31'],
    ['P4','P5','P12','P14','P21','P22','P29','P30'],
  ],
  f: [['F1','F2','F3','F4','F5','F6','F7']],
  l: [['L1','L2','L3','L4','L5','L6','L7']],
  wia: [['A19','A18','A17','A16','A15','A14','A12','A11','A10','A9']],
  wid: [['D19','D18','D17','D16','D15','D14','D12','D11','D10','D9']],
  wib: [['WA8','WA7','WA6','WA5','WA4','WA3','WA2','WA1']],
  wie: [['WD8','WD7','WD6','WD5','WD4','WD3','WD2','WD1']],
};

function populateMap(mode) {
  Object.keys(ZONE_SEAT_ORDER).forEach(zone => {
    const container = document.getElementById(`${mode}-z-${zone}`);
    if (!container) return;
    container.innerHTML = '';
    ZONE_SEAT_ORDER[zone].forEach(rowIds => {
      const rowEl = document.createElement('div');
      rowEl.style.cssText = 'display:flex;gap:3px;';
      rowIds.forEach(id => {
        if (!S.seats[id]) return;
        rowEl.appendChild(createSeatEl(id, mode));
      });
      container.appendChild(rowEl);
    });
  });
}

function createSeatEl(id, mode) {
  const s = S.seats[id];
  const t = TIERS[s.tier];
  const el = document.createElement('div');
  const isSpeaker = SPEAKER_IDS.has(id);

  if (mode === 'customer') {
    if (isSpeaker) {
      // ลำโพง: แสดงแต่กดไม่ได้
      el.style.cssText = `width:30px;height:30px;border-radius:5px;border:1.5px solid ${t.color};background:${t.color}18;color:${t.color};display:inline-flex;align-items:center;justify-content:center;font-size:0.48rem;font-weight:700;flex-shrink:0;opacity:0.45;cursor:default;`;
    } else {
      el.className = 'seat' +
        (s.closed ? ' closed' : '') +
        (s.taken && !s.closed ? ' taken' : '') +
        (s.pending && !s.closed ? ' pending-s' : '') +
        (S.cart.includes(id) ? ' selected' : '');
      el.style.cssText = `border-color:${t.color};background:${t.color}${s.closed?'08':(s.taken||s.pending)?'15':'55'};color:#fff;`;
      if (!s.closed && !s.taken && !s.pending) {
        el.addEventListener('click', () => toggleCart(id));
      }
    }
  } else {
    // owner mode
    if (isSpeaker) {
      el.style.cssText = `width:28px;height:28px;border-radius:4px;border:1.5px solid ${t.color};background:${t.color}18;color:${t.color};display:inline-flex;align-items:center;justify-content:center;font-size:0.48rem;font-weight:700;flex-shrink:0;opacity:0.4;cursor:default;`;
    } else {
      el.className = 'fp-seat' +
        (s.closed ? ' fp-closed' : '') +
        (s.taken && !s.closed && !s.pending ? ' fp-taken' : '') +
        (s.pending ? ' fp-pending' : '') +
        (!s.closed && !s.taken && !s.pending ? ' fp-avail' : '');
      el.style.cssText = `border-color:${t.color};background:${t.color}${s.closed?'08':s.taken?'15':'55'};color:#fff;`;
      el.addEventListener('click', () => openSeatAction(id));
    }
  }

  el.textContent = lbl(id);
  el.dataset.sid = id;
  el.title = isSpeaker ? lbl(id) : id;
  return el;
}

function refreshSeatEl(id) {
  ['customer','owner'].forEach(mode => {
    const el = document.querySelector(`#${mode}-map-inner [data-sid="${id}"]`);
    if (!el) return;
    el.replaceWith(createSeatEl(id, mode));
  });
}

// Rebuild customer map completely
function rebuildCustomerMap() {
  const custInner = document.getElementById('cust-map-inner');
  if (!custInner) return;
  custInner.innerHTML = '';
  custInner.appendChild(buildMapHTML('customer'));
  populateMap('customer');
  // applyDimEffect ใช้ inline style — ต้องเรียกหลัง DOM สร้างเสร็จ
  if (typeof applyDimEffect === 'function') applyDimEffect();
}

// Rebuild owner map completely
function rebuildOwnerMap() {
  const ownerInner = document.getElementById('owner-map-inner');
  if (!ownerInner) return;
  ownerInner.innerHTML = '';
  ownerInner.appendChild(buildMapHTML('owner'));
  populateMap('owner');
}

// Refresh a single seat only in owner map
function refreshOwnerSeatEl(id) {
  const el = document.querySelector(`#owner-map-inner [data-sid="${id}"]`);
  if (!el) return;
  el.replaceWith(createSeatEl(id, 'owner'));
}

function validatePersons(input) {
  const max = Math.max(1, S.cart.length) * 5;
  if (parseInt(input.value) > max) { input.value = max; toast(`จำนวนคนสูงสุด ${max} คน (${S.cart.length} ที่นั่ง × 5)`,'warn'); }
  if (parseInt(input.value) < 1 || isNaN(parseInt(input.value))) input.value = 1;
}

function syncPersonsMax() {
  const input = document.getElementById('b-persons');
  if (!input) return;
  const max = Math.max(1, S.cart.length) * 5;
  input.max = max;
  input.value = max; // auto-fill to max of selected seats
}

// =====================================================
