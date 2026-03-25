// =====================================================
// STATE
// =====================================================
// =====================================================
// API — เชื่อม XAMPP / restaurant_db
// =====================================================
const API_URL = 'api.php';

async function api(action, body = null) {
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), 5000); // timeout 5 วิ
  try {
    let res;
    if (body) {
      res = await fetch(API_URL, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action, ...body}),
        signal: controller.signal
      });
    } else {
      res = await fetch(`${API_URL}?action=${action}`, { signal: controller.signal });
    }
    clearTimeout(timer);
    const json = await res.json();
    if (!json.success) throw new Error(json.error || 'API error');
    return json;
  } catch(e) {
    clearTimeout(timer);
    console.error('API error:', e.message);
    throw e;
  }
}

const S = {
  role: 'customer',
  bookingMode: 'free',
  account: {name:'KNOCK OUT CONCERT CO.,LTD.', number:'0-1234-56789-0', bank:'กสิกรไทย (KBANK)'},
  bookings: [],
  seats: {},       // {id, tier, taken, pending, closed}
  selectedDate: '',  // วันที่เลือก (YYYY-MM-DD) — ผังร้านแสดงตามวันนี้
  closedZones: new Set(),
  cart: [],
  slipData: null,
  promos: [], // โหลดจาก promos_data.js
  promoIdx: 0,
  promoTimer: null,
};

// =====================================================
