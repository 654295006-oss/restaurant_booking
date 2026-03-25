// =====================================================
// QR DRAW
// =====================================================
function drawQR(canvasId, text) {
  const canvas=document.getElementById(canvasId); if(!canvas) return;
  const ctx=canvas.getContext('2d'); const size=160;
  ctx.fillStyle='#fff'; ctx.fillRect(0,0,size,size);
  let hash=0; for(let i=0;i<text.length;i++) hash=((hash<<5)-hash)+text.charCodeAt(i)|0;
  const cells=21; const cs=size/cells;
  ctx.fillStyle='#000';
  [[0,0],[0,14],[14,0]].forEach(([r,c])=>{
    ctx.fillRect(c*cs,r*cs,7*cs,7*cs);
    ctx.fillStyle='#fff'; ctx.fillRect((c+1)*cs,(r+1)*cs,5*cs,5*cs);
    ctx.fillStyle='#000'; ctx.fillRect((c+2)*cs,(r+2)*cs,3*cs,3*cs);
    ctx.fillStyle='#000';
  });
  for(let r=0;r<cells;r++) for(let c=0;c<cells;c++){
    const skip=(r<8&&c<8)||(r<8&&c>12)||(r>12&&c<8);
    if(!skip&&(hash>>((r*cells+c)%31))&1) ctx.fillRect(c*cs,r*cs,cs,cs);
  }
  ctx.fillStyle='rgba(255,255,255,.92)'; ctx.fillRect(7*cs,7*cs,7*cs,7*cs);
  ctx.fillStyle='#003399'; ctx.font=`bold ${cs*1.6}px sans-serif`; ctx.textAlign='center';
  ctx.fillText('PP',size/2,size/2+cs*.6);
  ctx.fillStyle='#ff6600'; ctx.font=`${cs*.65}px sans-serif`;
  ctx.fillText('PromptPay',size/2,size/2+cs*1.8);
}

// =====================================================
// PROFILE
// =====================================================
function saveProfile() {
  const fn=document.getElementById('p-fname').value; const ln=document.getElementById('p-lname').value;
  document.getElementById('p-display').textContent=fn+' '+ln;
  document.getElementById('uName').textContent=fn+' '+ln;
  document.getElementById('uInitial').textContent=fn[0]||'ส';
  toast('บันทึกแล้ว ✓');
}

// =====================================================
// NAV
// =====================================================
function goPage(name, el) {
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.si').forEach(s=>s.classList.remove('active'));
  document.getElementById('page-'+name)?.classList.add('active');
  if(el) el.classList.add('active');
  if(name==='home') { updateHomeStats(); renderPromoSlider(); resetPromoTimer(); }
  if(name==='booking') { updateSeatStats(); }
  if(name==='history') renderHistory();
  if(name==='profile') { renderHistory(); }
  if(name==='floorplan') { updateFPStats(); }
  if(name==='all-bookings') { renderAllBk(); }
  if(name==='members') renderMembers();
  if(name==='settings') { renderPromoEdit(); }
}

function switchRole(role) {
  S.role = role;
  document.querySelectorAll('.nav-tab').forEach(t=>t.classList.remove('active'));
  event.currentTarget.classList.add('active');
  document.getElementById('menuCustomer').style.display = role==='customer'?'':'none';
  document.getElementById('menuOwner').style.display = role==='owner'?'':'none';
  document.getElementById('uName').textContent = role==='customer'?
    (document.getElementById('p-fname')?.value||'สมชาย')+' '+(document.getElementById('p-lname')?.value||'ใจดี') : 'เจ้าของร้าน';
  document.getElementById('uInitial').textContent = role==='customer'?'ส':'ร';
  const firstSi = role==='customer'?document.querySelector('#menuCustomer .si'):document.querySelector('#menuOwner .si');
  goPage('home', firstSi);
}

// =====================================================
// MODAL HELPERS
// =====================================================
function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
window.onclick=e=>{['modal-book','modal-slip','modal-approve','modal-zone','modal-seat-action'].forEach(id=>{if(e.target===document.getElementById(id))closeModal(id);});};

// =====================================================
// TOAST
// =====================================================
function toast(msg,type=''){
  const el=document.getElementById('toast');
  el.textContent=msg;el.className='show'+(type?' '+type:'');
  clearTimeout(el._t);el._t=setTimeout(()=>el.className='',3000);
}

// =====================================================
// DRAG SCROLL
// =====================================================
function initDragScroll(id){
  const el=document.getElementById(id); if(!el) return;
  let down=false,sx,sl;
  el.addEventListener('mousedown',e=>{if(e.target.dataset?.sid)return;down=true;sx=e.pageX-el.offsetLeft;sl=el.scrollLeft;el.style.cursor='grabbing';});
  ['mouseleave','mouseup'].forEach(ev=>el.addEventListener(ev,()=>{down=false;el.style.cursor='grab';}));
  el.addEventListener('mousemove',e=>{if(!down)return;e.preventDefault();el.scrollLeft=sl-(e.pageX-el.offsetLeft-sx);});
}
