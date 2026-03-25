// =====================================================
// PROMOS DATA — รูปภาพ base64 (แก้ไขที่นี่)
// =====================================================
// วิธีเปลี่ยนรูป: แทนที่ค่า img ด้วย base64 ของรูปใหม่
// หรือลบ img แล้วใส่ color แทนได้

const PROMO_DATA = [
  {
    id: 1,
    title: 'SUNSHINE CONCERT',
    subtitle: '15 กันยายน 2568 · Thunder Dome',
    color: 'linear-gradient(135deg,#1a0533,#3a0966)',
    img: null,
  },
  {
    id: 2,
    title: 'KNOCK OUT ZONE NEW!',
    subtitle: 'โซนใหม่เปิดแล้ว · จำนวนจำกัด',
    color: 'linear-gradient(135deg,#1a0000,#4a0000)',
    img: null,
  },
  {
    id: 3,
    title: 'EARLY BIRD',
    subtitle: 'จองล่วงหน้า รับส่วนลดพิเศษ',
    color: 'linear-gradient(135deg,#001a0a,#004a20)',
    img: null,
  },
];
// หมายเหตุ: ไฟล์นี้โหลดก่อน init.js
// S.promos จะถูกตั้งค่าตรงนี้ก่อน จากนั้น init() จะ override ด้วยข้อมูลจาก DB ถ้ามี
