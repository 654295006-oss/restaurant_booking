// =====================================================
// PROMO SLIDER
// =====================================================
function renderPromoSlider() {
  const track = document.getElementById('promo-track');
  const dots = document.getElementById('promo-dots');
  if (!track) return;
  track.innerHTML = S.promos.map(p => `
    <div class="promo-slide">
      ${p.img ? `<img src="${p.img}" alt="${p.title}">` : `<div style="width:100%;height:100%;background:${p.color}"></div>`}
      <div class="promo-text"><h3>${p.title}</h3><p>${p.subtitle}</p></div>
    </div>
  `).join('');
  dots.innerHTML = S.promos.map((_,i)=>`<div class="promo-dot${i===S.promoIdx?' active':''}" onclick="promoGo(${i})"></div>`).join('');
  promoGo(S.promoIdx, false);
}

function promoGo(idx, animate=true) {
  S.promoIdx = (idx + S.promos.length) % S.promos.length;
  const track = document.getElementById('promo-track');
  if (!track) return;
  if (!animate) track.style.transition='none'; else track.style.transition='transform .5s ease';
  track.style.transform = `translateX(-${S.promoIdx*100}%)`;
  document.querySelectorAll('.promo-dot').forEach((d,i)=>d.classList.toggle('active',i===S.promoIdx));
}

function promoMove(dir) {
  promoGo(S.promoIdx + dir);
  resetPromoTimer();
}

function resetPromoTimer() {
  clearInterval(S.promoTimer);
  S.promoTimer = setInterval(()=>promoMove(1), 4000);
}

// PROMO EDIT
function renderPromoEdit() {
  const el = document.getElementById('promo-edit-list');
  if (!el) return;
  el.innerHTML = S.promos.map((p,i) => `
    <div class="promo-edit-item">
      ${p.img ? `<img class="promo-thumb" src="${p.img}">` : `<div class="promo-thumb-placeholder" style="background:${p.color}">🖼</div>`}
      <div style="flex:1;min-width:0">
        <input class="fi" style="margin-bottom:5px;font-size:0.8rem" value="${p.title}" oninput="S.promos[${i}].title=this.value;renderPromoSlider()">
        <input class="fi" style="font-size:0.75rem" value="${p.subtitle}" oninput="S.promos[${i}].subtitle=this.value;renderPromoSlider()">
      </div>
      <div style="display:flex;flex-direction:column;gap:5px">
        <button class="btn btn-s btn-sm" onclick="document.getElementById('promo-img-${i}').click()">🖼 เปลี่ยนภาพ</button>
        <input type="file" id="promo-img-${i}" accept="image/*" style="display:none" onchange="changePromoImg(${i},this)">
        <button class="btn btn-d btn-sm" onclick="deletePromo(${i})">🗑</button>
      </div>
    </div>
  `).join('');
}

function addPromoImage(input) {
  if (!input.files[0]) return;
  const reader = new FileReader();
  reader.onload = async e => {
    const newPromo = {title:'โปรโมชัน', subtitle:'รายละเอียด', color:'linear-gradient(135deg,#0a0a1a,#1a1a3a)', img:e.target.result};
    try { const r = await api('save_promo', newPromo); newPromo.id = r.id; } catch(e) { newPromo.id = Date.now(); }
    S.promos.push(newPromo);
    renderPromoSlider(); renderPromoEdit(); toast('เพิ่มภาพโปรโมชันแล้ว ✓');
  };
  reader.readAsDataURL(input.files[0]);
}

function changePromoImg(idx, input) {
  if (!input.files[0]) return;
  const reader = new FileReader();
  reader.onload = e => {
    S.promos[idx].img = e.target.result;
    renderPromoSlider(); renderPromoEdit();
    api('save_promo', S.promos[idx]).catch(()=>{});
    toast('เปลี่ยนภาพแล้ว ✓');
  };
  reader.readAsDataURL(input.files[0]);
}

async function deletePromo(idx) {
  const p = S.promos[idx];
  S.promos.splice(idx, 1);
  if (S.promoIdx >= S.promos.length) S.promoIdx = 0;
  renderPromoSlider(); renderPromoEdit();
  if (p?.id) api('delete_promo', {id: p.id}).catch(()=>{});
  toast('ลบโปรโมชันแล้ว');
}
