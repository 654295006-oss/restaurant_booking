// MAP CARD TOGGLE (ผังร้านหน้าจอง)
// =====================================================
function toggleMapCard() {
  const body = document.getElementById('map-collapsible');
  const btn  = document.getElementById('map-toggle-btn');
  const isOpen = !body.classList.contains('collapsed');
  if (isOpen) {
    body.classList.add('collapsed');
    btn.textContent = '▼ แสดง';
    btn.style.color = 'var(--muted)';
  } else {
    body.classList.remove('collapsed');
    btn.textContent = '▲ ซ่อน';
    btn.style.color = 'var(--accent2)';
  }
}

