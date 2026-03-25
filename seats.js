// =====================================================
// SEAT INIT
// =====================================================
function initSeat(id, tier, zone) {
  S.seats[id] = {id, tier, zone, taken:false, pending:false, closed:false};
  if (ZONES[zone]) ZONES[zone].ids.push(id);
}

function buildAllSeats() {
  // โซนหลังลำโพง (ชมพู)
  ['C5','C6','C7'].forEach(id => initSeat(id,'ko_pink','ko'));
  initSeat('sC4','ko_pink','ko');
  initSeat('LP_KO','ko_gray','ko');
  initSeat('C4','ko_pink','ko');

  // โซนBAR ใหม่ (ส้ม) ก.1–ก.8 + ก.9–ก.14
  ['ก.4','ก.3','ก.2','ก.1'].forEach(id => initSeat(id,'bar_orange','lf'));
  ['ก.5','ก.6','ก.7','ก.8'].forEach(id => initSeat(id,'bar_orange','lf'));
  ['ก.14','ก.12','ก.11','ก.10','ก.9'].forEach(id => initSeat(id,'bar_orange','lf'));

  // โซนซ้าย (ม่วง) 46–59 เท่านั้น
  [59,51,50].forEach(n => initSeat(`N${n}`,'left_purple','lp'));
  [52,49].forEach(n    => initSeat(`N${n}`,'left_purple','lp'));
  [58,53,48].forEach(n => initSeat(`N${n}`,'left_purple','lp'));
  [57,54,47].forEach(n => initSeat(`N${n}`,'left_purple','lp'));
  [56,55,46].forEach(n => initSeat(`N${n}`,'left_purple','lp'));
  initSeat('s55','left_purple','lp');
  initSeat('s46','left_purple','lp');

  // โซนหน้าBAR (แดง) สขย.1 สขย.2 + ลำโพง
  initSeat('LP_L','ko_gray','vvip');
  initSeat('LP_R','ko_gray','vvip');
  initSeat('s1','front_bar','vvip');
  initSeat('s2','front_bar','vvip');
  initSeat('LP_R2','ko_gray','vvip');

  // BAR 1–6 (แดง) + BAR column (เหลือง)
  initSeat('BR1','front_bar','barr'); initSeat('BR2','front_bar','barr');
  initSeat('BR3','front_bar','barr'); initSeat('BR4','front_bar','barr');
  initSeat('BR5','front_bar','barr'); initSeat('BR6','front_bar','barr');
  initSeat('BAR_V','bar_yellow','barr');

  // โซนกลาง (เขียว)
  [41,40,31,30,21,20].forEach(n => initSeat(`CM${n}`,'center_green','cm'));
  [42,39,32,29,22,19].forEach(n => initSeat(`CM${n}`,'center_green','cm'));
  [43,38,33,28,23,18].forEach(n => initSeat(`CM${n}`,'center_green','cm'));
  [44,37,34,27,24,17].forEach(n => initSeat(`CM${n}`,'center_green','cm'));
  [45,36,35,26,25,16].forEach(n => initSeat(`CM${n}`,'center_green','cm'));
  ['sCM45','sCM36','sCM35','sCM26','sCM25','CM15'].forEach(id => initSeat(id,'center_green','cm'));
  ['CR10','CR11','CR12','CR14'].forEach(id => initSeat(id,'center_green','cm'));

  // โซนใหม่ P (ฟ้า)
  [1,8,9,17,18,25,26,33].forEach(n => initSeat(`P${n}`,'new_cyan','p'));
  [2,7,10,16,19,24,27,32].forEach(n => initSeat(`P${n}`,'new_cyan','p'));
  [3,6,11,15,20,23,28,31].forEach(n => initSeat(`P${n}`,'new_cyan','p'));
  [4,5,12,14,21,22,29,30].forEach(n => initSeat(`P${n}`,'new_cyan','p'));

  // F / L (ฟ้า)
  [1,2,3,4,5,6,7].forEach(n => { initSeat(`F${n}`,'new_cyan','f'); initSeat(`L${n}`,'new_cyan','l'); });

  // WALK IN (น้ำเงิน)
  [19,18,17,16,15,14,12,11,10,9].forEach(n => initSeat(`A${n}`,'walkin','wia'));
  [19,18,17,16,15,14,12,11,10,9].forEach(n => initSeat(`D${n}`,'walkin','wid'));
  [8,7,6,5,4,3,2,1].forEach(n => initSeat(`WA${n}`,'walkin','wib'));
  [8,7,6,5,4,3,2,1].forEach(n => initSeat(`WD${n}`,'walkin','wie'));
}

// =====================================================
// SEAT LABEL
// =====================================================
function lbl(id) {
  const map = {
    'sC4':'ส.C4','LP_KO':'ลำโพง','LP_L':'ลำโพง','LP_R':'ลำโพง','LP_R2':'ลำโพง',
    's1':'สข.1','s2':'สข.2','s55':'ส.55','s46':'ส.46',
    'sCM45':'ส.45','sCM36':'ส.36','sCM35':'ส.35','sCM26':'ส.26','sCM25':'ส.25',
    'BAR_V':'BAR',
  };
  if (map[id]) return map[id];
  if (id.startsWith('CM'))  return id.slice(2);
  if (id.startsWith('CR'))  return id.slice(2);
  if (id.startsWith('WA'))  return 'A'+id.slice(2);
  if (id.startsWith('WD'))  return 'D'+id.slice(2);
  if (id.startsWith('BR'))  return id.slice(2);
  if (id.startsWith('N'))   return id.slice(1);
  return id;
}

// =====================================================
