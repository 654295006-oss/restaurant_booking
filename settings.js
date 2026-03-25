// =====================================================
// SETTINGS
// =====================================================
function previewMode() {
  document.getElementById('paid-config').style.display = document.getElementById('mode-select').value==='paid'?'':'none';
}

async function applyMode() {
  S.bookingMode    = document.getElementById('mode-select').value;
  S.account.name   = document.getElementById('acct-name')?.value  || S.account.name;
  S.account.number = document.getElementById('acct-number')?.value || S.account.number;
  S.account.bank   = document.getElementById('acct-bank')?.value   || S.account.bank;
  document.getElementById('curr-mode-lbl').textContent = S.bookingMode==='paid'?'💰 ชำระเงิน':'🆓 จองฟรี';
  const banner = document.getElementById('booking-mode-banner');
  if(banner){
    banner.style.background  = S.bookingMode==='paid'?'rgba(74,144,217,.1)':'rgba(76,175,130,.1)';
    banner.style.borderColor = S.bookingMode==='paid'?'rgba(74,144,217,.3)':'rgba(76,175,130,.3)';
    banner.style.color       = S.bookingMode==='paid'?'var(--info)':'var(--success)';
    banner.innerHTML = S.bookingMode==='paid'?'💳 <strong>โหมดชำระเงิน</strong>':'🆓 <strong>โหมดจองฟรี</strong>';
  }
  updateHomeStats();
  try {
    await api('save_settings', {
      shopName: 'SUNSHINE CONCERT',
      acctName: S.account.name, acctNumber: S.account.number,
      acctBank: S.account.bank, bookingMode: S.bookingMode,
    });
    toast('บันทึกการตั้งค่าแล้ว ✓');
  } catch(e) { toast('❌ บันทึกล้มเหลว', 'warn'); }
}

function refreshQR() {
  const num = document.getElementById('acct-number')?.value||'';
  const name = document.getElementById('acct-name')?.value||'';
  const bank = document.getElementById('acct-bank')?.value||'';
  document.getElementById('qr-acct-lbl').textContent=name;
  document.getElementById('qr-bank-lbl').textContent=bank+' · '+num;
  drawQR('qr-canvas', num+name);
}
