<?php /* Restaurant table reservation system — index.php */ ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>ระบบจองโต๊ะร้านอาหาร </title>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Noto+Serif+Thai:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* ═══════════════════════════════════════════
   DESIGN TOKENS
═══════════════════════════════════════════ */
:root{
  --bg:#0c0b09;--surface:#141210;--surface2:#1c1a16;--surface3:#242018;
  --border:#2a2620;--border2:#3a3530;
  --gold:#c9973a;--gold2:#e8b96a;--gold3:#f5d48a;
  --text:#ede8dc;--muted:#7a7060;--muted2:#5a5248;
  --success:#4caf82;--danger:#e05c5c;--warning:#e8b96a;--info:#4a90d9;
  --topbar-h:58px;--bn-h:60px;--sidebar-w:210px;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html,body{height:100%;}
body{font-family:'Sarabun',sans-serif;background:var(--bg);color:var(--text);min-height:100%;overflow-x:hidden;}

/* ─── TOPBAR ─── */
.topbar{position:fixed;top:0;left:0;right:0;height:var(--topbar-h);background:rgba(14,13,11,.95);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 14px;gap:10px;z-index:300;}
.brand{display:flex;flex-direction:column;line-height:1.1;}
.brand-name{font-family:'Noto Serif Thai',serif;font-size:1rem;font-weight:700;color:var(--gold2);}
.brand-sub{font-size:.6rem;color:var(--muted);font-weight:300;}
.role-toggle{display:flex;background:var(--surface2);border:1px solid var(--border2);border-radius:20px;padding:3px;gap:2px;margin-left:auto;}
.role-btn{padding:4px 11px;border-radius:16px;font-size:.7rem;font-weight:700;cursor:pointer;border:none;background:transparent;color:var(--muted);font-family:'Sarabun',sans-serif;transition:all .2s;white-space:nowrap;}
.role-btn.active{background:var(--gold);color:#000;}
.avatar{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold2));display:flex;align-items:center;justify-content:center;font-size:.68rem;font-weight:700;color:#000;flex-shrink:0;}

/* ─── SHELL ─── */
.shell{display:flex;padding-top:var(--topbar-h);min-height:100vh;}

/* ─── SIDEBAR (desktop ≥ 768px) ─── */
.sidebar{display:none;}
@media(min-width:768px){
  .sidebar{display:flex;flex-direction:column;width:var(--sidebar-w);min-width:var(--sidebar-w);position:fixed;top:var(--topbar-h);left:0;bottom:0;background:var(--surface);border-right:1px solid var(--border);overflow-y:auto;padding:10px 8px;gap:1px;z-index:200;}
  .content{margin-left:var(--sidebar-w);padding-bottom:28px!important;}
}
.sec-label{font-size:.58rem;color:var(--muted2);text-transform:uppercase;letter-spacing:.12em;padding:12px 10px 4px;font-weight:700;}
.si{display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:8px;cursor:pointer;font-size:.8rem;color:var(--muted);transition:all .15s;position:relative;}
.si:hover{background:var(--surface2);color:var(--text);}
.si.active{background:rgba(201,151,58,.13);color:var(--gold2);}
.si.active::before{content:'';position:absolute;left:0;top:25%;bottom:25%;width:3px;background:var(--gold);border-radius:0 3px 3px 0;}
.si .ic{width:18px;text-align:center;font-size:.88rem;}
.si .badge{margin-left:auto;background:var(--warning);color:#000;font-size:.57rem;font-weight:700;padding:2px 6px;border-radius:10px;}

/* ─── CONTENT ─── */
.content{flex:1;padding:18px 14px calc(var(--bn-h) + 18px);overflow-x:hidden;max-width:100%;}

/* ─── BOTTOM NAV (mobile < 768px) ─── */
.bottom-nav{display:flex;position:fixed;bottom:0;left:0;right:0;height:var(--bn-h);background:rgba(12,11,9,.97);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-top:1px solid var(--border);z-index:300;padding-bottom:env(safe-area-inset-bottom,0);}
.bn-item{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;cursor:pointer;border:none;background:transparent;color:var(--muted);font-family:'Sarabun',sans-serif;transition:color .2s;padding:6px 0;position:relative;-webkit-tap-highlight-color:transparent;}
.bn-item.active{color:var(--gold2);}
.bn-icon{font-size:1.1rem;line-height:1;}
.bn-label{font-size:.55rem;font-weight:700;}
.bn-dot{position:absolute;top:6px;right:calc(50% - 13px);width:7px;height:7px;border-radius:50%;background:var(--warning);border:1.5px solid var(--bg);}
@media(min-width:768px){.bottom-nav{display:none;}}

/* ─── PAGES ─── */
.page{display:none;}.page.active{display:block;}
.page-hd{margin-bottom:16px;}
.page-hd h1{font-family:'Noto Serif Thai',serif;font-size:1.22rem;font-weight:700;display:flex;align-items:center;gap:8px;}
.page-hd p{color:var(--muted);font-size:.75rem;margin-top:3px;}

/* ─── STAT GRID ─── */
.stats-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:9px;margin-bottom:14px;}
@media(min-width:480px){.stats-grid{grid-template-columns:repeat(4,1fr);}}
.stat{background:var(--surface);border:1px solid var(--border);border-radius:11px;padding:13px 14px 11px;position:relative;overflow:hidden;}
.stat::after{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:var(--c,var(--gold));border-radius:11px 11px 0 0;}
.stat .lbl{font-size:.66rem;color:var(--muted);margin-bottom:4px;}
.stat .val{font-size:1.5rem;font-weight:700;color:var(--gold2);line-height:1;}
.stat .sub{font-size:.62rem;color:var(--muted);margin-top:3px;}

/* ─── CARD ─── */
.card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:14px;margin-bottom:12px;}
.card-title{font-size:.8rem;font-weight:700;color:var(--gold2);margin-bottom:12px;display:flex;align-items:center;gap:6px;}

/* ─── PROMO SLIDER ─── */
.promo-wrap{border-radius:12px;overflow:hidden;position:relative;aspect-ratio:16/7;background:var(--surface2);margin-bottom:12px;border:1px solid var(--border);}
@media(min-width:768px){.promo-wrap{aspect-ratio:16/5;}}
.promo-track{display:flex;height:100%;transition:transform .5s cubic-bezier(.4,0,.2,1);}
.promo-slide{min-width:100%;height:100%;position:relative;display:flex;align-items:flex-end;}
.promo-bg{position:absolute;inset:0;}
.promo-txt{position:relative;z-index:2;padding:14px 16px;background:linear-gradient(transparent,rgba(0,0,0,.75));width:100%;}
.promo-txt h3{font-family:'Noto Serif Thai',serif;font-size:.95rem;font-weight:700;color:#fff;margin-bottom:2px;}
.promo-txt p{font-size:.72rem;color:rgba(255,255,255,.72);}
.promo-dots{position:absolute;bottom:9px;right:10px;display:flex;gap:5px;z-index:3;}
.promo-dot{width:6px;height:6px;border-radius:3px;background:rgba(255,255,255,.3);cursor:pointer;transition:all .25s;border:none;}
.promo-dot.active{background:var(--gold2);width:16px;}
.promo-arrow{position:absolute;top:50%;transform:translateY(-50%);background:rgba(0,0,0,.42);border:none;color:#fff;width:26px;height:26px;border-radius:50%;cursor:pointer;font-size:.85rem;display:flex;align-items:center;justify-content:center;z-index:3;transition:background .2s;}
.promo-arrow:hover{background:rgba(0,0,0,.7);}

/* ─── SEAT MAP ─── */
.map-scroll{overflow-x:auto;cursor:grab;padding-bottom:6px;-webkit-overflow-scrolling:touch;scrollbar-width:thin;scrollbar-color:var(--border2) transparent;}
.map-scroll:active{cursor:grabbing;}
.map-inner{width:max-content;user-select:none;}
.zlbl{font-size:.51rem;font-weight:800;margin-bottom:4px;}
#map-collapsible{overflow:hidden;transition:max-height .32s ease,opacity .28s ease;max-height:2000px;opacity:1;}
#map-collapsible.collapsed{max-height:0;opacity:0;}

/* Customer seats */
.seat{width:30px;height:30px;border-radius:5px;border:1.5px solid;display:inline-flex;align-items:center;justify-content:center;font-size:.5rem;font-weight:700;cursor:pointer;transition:all .15s;flex-shrink:0;user-select:none;position:relative;color:#fff;}
.seat:hover:not(.taken):not(.closed):not(.pending-s){transform:scale(1.18);z-index:5;}
.seat.taken{opacity:.22;cursor:not-allowed;text-decoration:line-through;}
.seat.pending-s{outline:2px dashed var(--warning);opacity:.55;cursor:not-allowed;}
.seat.closed{opacity:.12;cursor:not-allowed;filter:grayscale(.9);}
.seat.dimmed{opacity:.14!important;filter:grayscale(.7);pointer-events:none;}
@keyframes spulse{0%{box-shadow:0 0 0 0 rgba(255,220,50,.7),0 0 10px 2px rgba(255,255,255,.35);}70%{box-shadow:0 0 0 7px rgba(255,220,50,0),0 0 16px 4px rgba(255,255,255,.1);}100%{box-shadow:0 0 0 0 rgba(255,220,50,0);}}
.seat.selected{outline:3px solid #fff!important;filter:brightness(1.6)!important;box-shadow:0 0 10px 3px rgba(255,255,100,.55)!important;transform:scale(1.2)!important;z-index:10!important;animation:spulse 1.2s ease-out infinite;background:rgba(255,255,150,.3)!important;}

/* Owner fp-seats */
.fp-seat{width:28px;height:28px;border-radius:4px;border:1.5px solid;display:inline-flex;align-items:center;justify-content:center;font-size:.49rem;font-weight:700;cursor:pointer;transition:all .15s;flex-shrink:0;position:relative;color:#fff;}
.fp-seat:hover{transform:scale(1.15);z-index:5;}
.fp-seat.fp-closed{opacity:.12;filter:grayscale(.9);}
.fp-seat.fp-taken{opacity:.24;}
.fp-seat.fp-pending{outline:2px dashed var(--warning);opacity:.58;}

/* Speaker (non-interactive) */
.spk{width:30px;height:30px;border-radius:5px;border:1.5px solid;display:inline-flex;align-items:center;justify-content:center;font-size:.44rem;font-weight:700;flex-shrink:0;opacity:.38;cursor:default;}

/* Legend */
.legend{display:flex;gap:10px;flex-wrap:wrap;padding-top:9px;margin-top:8px;border-top:1px solid var(--border);font-size:.67rem;color:var(--muted);}

/* ─── FORM ─── */
.form-grid{display:grid;grid-template-columns:1fr;gap:10px;margin-bottom:10px;}
@media(min-width:600px){.form-grid{grid-template-columns:1fr 1fr;}}
@media(min-width:900px){.form-grid{grid-template-columns:1fr 1fr 1fr;}}
.fg{margin-bottom:9px;}
.fl{font-size:.72rem;color:var(--muted);margin-bottom:4px;display:block;font-weight:600;}
.fi{width:100%;background:var(--bg);border:1px solid var(--border2);border-radius:7px;padding:8px 11px;color:var(--text);font-size:.84rem;font-family:'Sarabun',sans-serif;outline:none;transition:border-color .2s;-webkit-appearance:none;}
.fi:focus{border-color:var(--gold);}
.fi::placeholder{color:var(--muted2);}
.fr{display:grid;grid-template-columns:1fr 1fr;gap:9px;}

/* ─── BUTTONS ─── */
.btn{padding:8px 16px;border-radius:8px;font-size:.81rem;font-weight:700;cursor:pointer;border:none;font-family:'Sarabun',sans-serif;transition:all .2s;display:inline-flex;align-items:center;justify-content:center;gap:5px;-webkit-tap-highlight-color:transparent;}
.btn-p{background:linear-gradient(135deg,var(--gold),var(--gold2));color:#000;}
.btn-p:hover{filter:brightness(1.1);}
.btn-s{background:var(--surface2);color:var(--text);border:1px solid var(--border2);}
.btn-s:hover{border-color:var(--gold);color:var(--gold2);}
.btn-g{background:#2ecc71;color:#000;}
.btn-g:hover{background:#27ae60;}
.btn-d{background:rgba(224,92,92,.14);color:var(--danger);border:1px solid rgba(224,92,92,.28);}
.btn-warn{background:rgba(232,185,106,.14);color:var(--warning);border:1px solid rgba(232,185,106,.28);}
.btn-sm{padding:4px 11px;font-size:.72rem;}
.btn-full{width:100%;}
.btn:disabled{opacity:.35;cursor:not-allowed;}

/* ─── PILLS ─── */
.pill{display:inline-flex;align-items:center;gap:3px;padding:2px 8px;border-radius:20px;font-size:.62rem;font-weight:700;}
.pill.confirmed{background:rgba(76,175,130,.14);color:var(--success);}
.pill.pending{background:rgba(232,185,106,.14);color:var(--warning);}
.pill.cancelled{background:rgba(224,92,92,.1);color:var(--danger);}

/* ─── BK ITEM ─── */
.bk-item{display:flex;align-items:flex-start;gap:10px;padding:11px 12px;border-radius:10px;background:var(--surface2);border:1px solid var(--border);margin-bottom:8px;}
.bk-id{font-family:monospace;font-size:.66rem;color:var(--gold2);background:rgba(201,151,58,.1);padding:2px 6px;border-radius:4px;}

/* ─── TABLE ─── */
.tbl-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;}
.tbl{width:100%;border-collapse:collapse;font-size:.78rem;min-width:580px;}
.tbl th{padding:8px 11px;text-align:left;font-size:.61rem;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);border-bottom:1px solid var(--border);white-space:nowrap;}
.tbl td{padding:8px 11px;border-bottom:1px solid var(--border);vertical-align:middle;}
.tbl tr:hover td{background:var(--surface2);}

/* ─── CART FLOAT (mobile) ─── */
.cart-float{position:fixed;bottom:calc(var(--bn-h) + 10px);left:12px;right:12px;background:rgba(20,18,16,.96);border:1px solid var(--gold);border-radius:14px;padding:10px 12px;display:flex;align-items:center;gap:8px;z-index:250;backdrop-filter:blur(10px);box-shadow:0 6px 28px rgba(0,0,0,.5);transition:transform .3s,opacity .3s;}
.cart-float.hidden{transform:translateY(130%);opacity:0;pointer-events:none;}
.cart-chip{padding:3px 7px;border-radius:5px;font-size:.67rem;font-weight:700;background:rgba(201,151,58,.18);border:1px solid var(--gold);color:var(--gold2);}
@media(min-width:768px){.cart-float{bottom:16px;left:auto;right:22px;max-width:400px;}}

/* ─── MODAL ─── */
.overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.78);z-index:500;align-items:flex-end;justify-content:center;backdrop-filter:blur(5px);}
.overlay.open{display:flex;}
@media(min-width:480px){.overlay{align-items:center;}.modal{border-radius:16px!important;max-width:500px!important;margin:0 auto;}}
.modal{background:var(--surface);border:1px solid var(--border2);border-radius:20px 20px 0 0;padding:18px 16px;width:100%;max-height:92vh;overflow-y:auto;animation:slideUpM .24s cubic-bezier(.4,0,.2,1);}
.modal::before{content:'';display:block;width:34px;height:4px;background:var(--border2);border-radius:2px;margin:0 auto 14px;}
@media(min-width:480px){.modal::before{display:none;}}
@keyframes slideUpM{from{transform:translateY(36px);opacity:0}to{transform:translateY(0);opacity:1}}
.modal-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
.modal-hd h2{font-family:'Noto Serif Thai',serif;font-size:.98rem;font-weight:700;}
.modal-close{background:var(--surface2);border:1px solid var(--border2);color:var(--muted);cursor:pointer;width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.82rem;}
.divider{height:1px;background:var(--border);margin:12px 0;}

/* ─── SLIP ZONE ─── */
.slip-zone{border:2px dashed var(--border2);border-radius:9px;padding:18px;text-align:center;cursor:pointer;transition:border-color .2s;font-size:.82rem;color:var(--muted);}
.slip-zone:hover{border-color:var(--gold);}
.qr-box{background:#fff;border-radius:10px;padding:10px;display:inline-block;text-align:center;}

/* ─── PROMO EDIT ─── */
.promo-edit-item{display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--surface2);border:1px solid var(--border);border-radius:8px;margin-bottom:8px;}
.promo-thumb{width:58px;height:40px;border-radius:5px;object-fit:cover;}
.promo-thumb-ph{width:58px;height:40px;border-radius:5px;background:var(--surface3);border:1px dashed var(--border2);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}

/* ─── MODE BADGE ─── */
.mode-badge{display:inline-flex;align-items:center;gap:5px;padding:5px 11px;border-radius:7px;font-size:.77rem;font-weight:700;}
.mode-free{background:rgba(76,175,130,.1);border:1px solid rgba(76,175,130,.3);color:var(--success);}
.mode-paid{background:rgba(74,144,217,.1);border:1px solid rgba(74,144,217,.3);color:var(--info);}

/* ─── CALENDAR ─── */
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:2px;padding:0 12px 14px;}
.cal-day-hd{font-size:.69rem;color:var(--muted);padding:4px 0;font-weight:700;text-align:center;}

/* ─── TOAST ─── */
#toast{position:fixed;bottom:calc(var(--bn-h) + 74px);left:50%;transform:translateX(-50%) translateY(16px);background:var(--surface);border:1px solid var(--border2);color:var(--text);padding:8px 18px;border-radius:30px;font-size:.77rem;font-weight:700;z-index:9999;opacity:0;transition:all .28s;pointer-events:none;white-space:nowrap;box-shadow:0 4px 18px rgba(0,0,0,.45);}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0);}
#toast.warn{border-color:var(--warning);color:var(--warning);}
#toast.ok{border-color:var(--success);color:var(--success);}
@media(min-width:768px){#toast{bottom:28px;}}
::-webkit-scrollbar{width:4px;height:4px;}
::-webkit-scrollbar-thumb{background:var(--border2);border-radius:3px;}

/* ─── CUSTOMER LOGIN GATE ─── */
.cust-login-gate{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 20px;text-align:center;min-height:220px;}
.cust-login-gate .gate-icon{font-size:3rem;margin-bottom:14px;}
.cust-login-gate h2{font-family:'Noto Serif Thai',serif;font-size:1.05rem;font-weight:700;margin-bottom:8px;}
.cust-login-gate p{font-size:.8rem;color:var(--muted);margin-bottom:18px;line-height:1.6;}
.cust-login-gate .gate-btns{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;}

/* ─── seat guest: ชี้มือได้แต่คลิกแล้วเด้ง login ─── */
.seat.guest-lock{cursor:pointer !important;}
.seat.guest-lock:hover:not(.taken):not(.closed):not(.pending-s){transform:scale(1.18);z-index:5;}

/* ─── Login nudge shake animation ─── */
@keyframes nudge-shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-5px)}40%{transform:translateX(5px)}60%{transform:translateX(-3px)}80%{transform:translateX(3px)}}
.nudge-shake{animation:nudge-shake .38s ease;}

/* ─── CUST AUTH MODAL TABS ─── */
.auth-tabs{display:flex;background:var(--surface2);border:1px solid var(--border2);border-radius:10px;padding:3px;gap:3px;margin-bottom:18px;}
.auth-tab{flex:1;padding:7px 0;border-radius:7px;font-size:.8rem;font-weight:700;cursor:pointer;border:none;background:transparent;color:var(--muted);font-family:'Sarabun',sans-serif;transition:all .2s;text-align:center;}
.auth-tab.active{background:linear-gradient(135deg,var(--gold),var(--gold2));color:#000;}

/* ─── CUSTOMER TOPBAR BADGE ─── */
.cust-badge{display:flex;align-items:center;gap:6px;padding:4px 10px;background:rgba(201,151,58,.12);border:1px solid var(--gold);border-radius:20px;font-size:.7rem;font-weight:700;color:var(--gold2);cursor:pointer;transition:all .2s;}
.cust-badge:hover{background:rgba(201,151,58,.22);}
.cust-badge-dot{width:7px;height:7px;border-radius:50%;background:var(--success);}
</style>
</head>
<body>

<!-- ═══════════════════════ TOPBAR ═══════════════════════ -->
<div class="topbar">
  <div class="brand">
    <div class="brand-name">KNOCKOUT</div>
    <div class="brand-sub" id="shop-name-display">ระบบจองโต๊ะร้านอาหาร</div>
  </div>
  <!-- Customer login badge (shown when logged in) -->
  <div id="cust-topbar-badge" class="cust-badge" onclick="openCustProfileModal()" style="display:none;margin-left:auto">
    <span class="cust-badge-dot"></span>
    <span id="cust-topbar-name">ผู้ใช้</span>
  </div>
  <!-- Login button (shown when logged out) -->
  <button id="cust-login-btn" class="btn btn-s btn-sm" onclick="openCustAuthModal('login')" style="margin-left:auto;font-size:.72rem">🔑 เข้าสู่ระบบ</button>
  <div class="role-toggle" style="margin-left:10px">
    <button class="role-btn active" id="btn-role-customer" onclick="switchRole('customer',this)">👤 ลูกค้า</button>
    <button class="role-btn" id="btn-role-owner" onclick="openLoginModal()">🏪 เจ้าของ</button>
  </div>
  <div class="avatar" id="uInitial">ส</div>
</div>

<div class="shell">

<!-- ═══════════════════════ SIDEBAR ═══════════════════════ -->
<nav class="sidebar">
  <div id="menuCustomer">
    <div class="sec-label">เมนูหลัก</div>
    <div class="si active" onclick="goPage('home',this)"><span class="ic">🏠</span>หน้าหลัก</div>
    <div class="si" onclick="goPage('booking',this)"><span class="ic">🎟</span>จองที่นั่ง</div>
    <div class="si" onclick="goPage('history',this)"><span class="ic">📋</span>ประวัติการจอง<span class="badge" id="badge-hist" style="display:none">0</span></div>
    <div class="si" onclick="goPage('profile',this)"><span class="ic">👤</span>ข้อมูลของฉัน</div>
  </div>
  <div id="menuOwner" style="display:none">
    <div class="sec-label">จัดการร้าน</div>
    <div class="si active" onclick="goPage('home',this)"><span class="ic">🏠</span>หน้าหลัก</div>
    <div class="si" onclick="goPage('floorplan',this)"><span class="ic">🗺</span>ผังร้าน</div>
    <div class="si" onclick="goPage('all-bookings',this)"><span class="ic">📋</span>รายการจอง<span class="badge warn" id="badge-pending" style="display:none">0</span></div>
    <div class="si" onclick="goPage('members',this)"><span class="ic">👥</span>สมาชิก</div>
    <div class="si" onclick="goPage('settings',this)"><span class="ic">⚙️</span>ตั้งค่า</div>
  </div>
</nav>

<!-- ═══════════════════════ CONTENT ═══════════════════════ -->
<div class="content">

<!-- ══ HOME ══ -->
<div class="page active" id="page-home">
  <div class="page-hd"><h1>🏠 หน้าหลัก</h1><p id="today-label"></p></div>
  <div class="stats-grid">
    <div class="stat" style="--c:var(--gold)"><div class="lbl">ที่นั่งทั้งหมด</div><div class="val" id="st-total">—</div><div class="sub">ทุก zone</div></div>
    <div class="stat" style="--c:var(--success)"><div class="lbl">ที่นั่งว่าง</div><div class="val" id="st-avail" style="color:var(--success)">—</div><div class="sub">พร้อมจอง</div></div>
    <div class="stat" style="--c:var(--warning)"><div class="lbl">จองวันนี้</div><div class="val" id="st-today" style="color:var(--warning)">0</div><div class="sub">รายการ</div></div>
    <div class="stat" style="--c:var(--info)"><div class="lbl">โหมดจอง</div><div class="val" id="st-mode" style="font-size:.88rem;padding-top:6px">🆓 ฟรี</div><div class="sub" id="st-mode-sub">ไม่มีค่าใช้จ่าย</div></div>
  </div>
  <!-- Promo slider -->
  <div class="promo-wrap">
    <div class="promo-track" id="promo-track"></div>
    <button class="promo-arrow" style="left:9px" onclick="promoMove(-1)">‹</button>
    <button class="promo-arrow" style="right:9px" onclick="promoMove(1)">›</button>
    <div id="promo-dots" style="position:absolute;bottom:9px;right:10px;display:flex;gap:5px;z-index:4"></div>
  </div>
  <!-- Recent bookings -->
  <div class="card"><div class="card-title">📋 การจองล่าสุด</div><div id="recent-bk"></div></div>
</div>

<!-- ══ BOOKING ══ -->
<div class="page" id="page-booking">
  <div class="page-hd"><h1>🎟 จองที่นั่ง</h1><p>แตะที่นั่งที่ต้องการ · เลื่อนซ้ายขวาได้</p></div>

  <!-- ── Map card — เห็นได้เสมอ ไม่ว่า login หรือไม่ ── -->
  <div class="card" style="padding:12px;margin-bottom:10px">
    <div style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;user-select:none;margin-bottom:10px;flex-wrap:wrap;gap:8px" onclick="toggleMapCard()">
      <span class="card-title" style="margin:0">🗺 ผังร้าน</span>
      <div style="display:flex;gap:8px;align-items:center">
        <div id="booking-mode-banner" class="mode-badge mode-free">🆓 โหมดจองฟรี</div>
        <button id="map-toggle-btn" class="btn btn-s btn-sm">▲ ซ่อน</button>
      </div>
    </div>
    <div id="map-collapsible">
      <!-- Map wrapper with login-nudge overlay -->
      <div style="position:relative">
        <div class="map-scroll" id="cust-map-scroll"><div class="map-inner" id="cust-map-inner"></div></div>
        <!-- Nudge bar — แสดงเมื่อไม่ได้ login ซ้อนอยู่ด้านล่าง map -->
        <div id="map-login-nudge" style="display:none;position:sticky;bottom:0;left:0;right:0;background:linear-gradient(0deg,rgba(12,11,9,.97) 60%,rgba(12,11,9,0));padding:18px 16px 12px;text-align:center;pointer-events:none">
          <div style="pointer-events:auto;display:inline-flex;align-items:center;gap:10px;background:rgba(201,151,58,.12);border:1px solid var(--gold);border-radius:12px;padding:10px 18px;backdrop-filter:blur(8px)">
            <span style="font-size:.85rem">🔑</span>
            <span style="font-size:.8rem;font-weight:600;color:var(--gold2)">เข้าสู่ระบบเพื่อเลือกที่นั่ง</span>
            <button class="btn btn-p btn-sm" onclick="openCustAuthModal('login')" style="font-size:.75rem;padding:5px 13px">เข้าสู่ระบบ</button>
            <button class="btn btn-s btn-sm" onclick="openCustAuthModal('register')" style="font-size:.75rem;padding:5px 13px">สมัครสมาชิก</button>
          </div>
        </div>
      </div>
      <div class="legend">
        <span style="color:var(--success)">● ว่าง</span>
        <span style="color:var(--danger)">● จองแล้ว</span>
        <span style="color:var(--warning)">◌ รออนุมัติ</span>
        <span style="color:var(--muted)">✕ ปิดโต๊ะ</span>
        <span style="color:var(--gold2)">★ เลือกอยู่</span>
      </div>
    </div>
  </div>

  <!-- ── Booking Form — เห็นเมื่อ login แล้วเท่านั้น ── -->
  <div id="booking-content" style="display:none">
    <div class="form-grid">
      <div class="card">
        <div class="card-title">📅 ข้อมูลการจอง</div>
        <!-- logged-in customer info bar -->
        <div id="b-cust-info-bar" style="display:flex;align-items:center;gap:10px;padding:8px 10px;background:rgba(76,175,130,.08);border:1px solid rgba(76,175,130,.25);border-radius:8px;margin-bottom:10px;font-size:.79rem">
          <span style="font-size:1.1rem">👤</span>
          <div style="flex:1">
            <div style="font-weight:700;color:var(--success)" id="b-cust-bar-name">—</div>
            <div style="color:var(--muted);font-size:.71rem" id="b-cust-bar-phone">—</div>
          </div>
          <button class="btn btn-s btn-sm" onclick="openCustProfileModal()" style="font-size:.68rem">✏️ แก้ไข</button>
        </div>
        <div class="fr">
          <div class="fg"><label class="fl">ชื่อผู้จอง *</label><input class="fi" id="b-name" placeholder="ชื่อ-นามสกุล"></div>
          <div class="fg"><label class="fl">เบอร์โทร *</label><input class="fi" id="b-phone" placeholder="08x-xxx-xxxx" type="tel" maxlength="10"></div>
        </div>
        <div class="fg">
          <label class="fl">วันที่จอง *</label>
          <div id="b-date-display" onclick="openCalModal()" style="cursor:pointer;padding:8px 12px;border:1px solid var(--border2);border-radius:7px;background:var(--bg);color:var(--text);font-size:.84rem;display:flex;align-items:center;justify-content:space-between">
            <span id="b-date-label">เลือกวันที่</span><span style="color:var(--gold2)">📅</span>
          </div>
          <input type="hidden" id="b-date">
        </div>
        <div class="fr">
          <div class="fg"><label class="fl">เวลา</label><select class="fi" id="b-time"><option>17:00</option><option selected>18:00</option><option>19:00</option><option>20:00</option></select></div>
          <div class="fg"><label class="fl">จำนวนคน</label><input class="fi" type="number" id="b-persons" min="1" max="30" value="1" oninput="validatePersons(this)"></div>
        </div>
        <div class="fg"><label class="fl">หมายเหตุ</label><input class="fi" id="b-note" placeholder="เช่น วันเกิด, อาหารพิเศษ"></div>
      </div>
      <div class="card">
        <div class="card-title">🛒 ที่นั่งที่เลือก</div>
        <div id="cart-list" style="min-height:38px;font-size:.82rem;color:var(--muted)">ยังไม่ได้เลือกที่นั่ง</div>
        <div id="cart-total" style="display:none;justify-content:space-between;padding-top:8px;margin-top:6px;border-top:1px solid var(--border2);align-items:center">
          <span style="font-size:.77rem;color:var(--muted)">รวม</span>
          <span id="cart-amt" style="font-size:.95rem;font-weight:700;color:var(--gold2)">ฟรี</span>
        </div>
        <button class="btn btn-p btn-full" id="btn-book" style="margin-top:10px" disabled onclick="openBookModal()">✅ ยืนยันการจอง</button>
      </div>
      <div class="card">
        <div class="card-title">📊 สถานะที่นั่ง</div>
        <div style="display:grid;gap:7px;font-size:.81rem;margin-bottom:10px">
          <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">ทั้งหมด (เปิดอยู่)</span><span id="vs-total" style="font-weight:600">—</span></div>
          <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">ว่าง</span><span id="vs-avail" style="color:var(--success);font-weight:600">—</span></div>
          <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">จองแล้ว</span><span id="vs-taken" style="color:var(--danger);font-weight:600">—</span></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Login Gate Banner — เห็นเมื่อยังไม่ login (ใต้ map) ── -->
  <div id="booking-login-gate" style="display:none">
    <div class="card" style="border-color:rgba(201,151,58,.35);background:rgba(201,151,58,.05)">
      <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
        <div style="font-size:2rem">🎟</div>
        <div style="flex:1;min-width:180px">
          <div style="font-weight:700;font-size:.92rem;color:var(--gold2);margin-bottom:3px">พร้อมจองที่นั่งแล้วใช่ไหม?</div>
          <div style="font-size:.77rem;color:var(--muted)">เข้าสู่ระบบหรือสมัครสมาชิกฟรีเพื่อเลือกที่นั่งและยืนยันการจอง</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button class="btn btn-p" onclick="openCustAuthModal('login')">🔑 เข้าสู่ระบบ</button>
          <button class="btn btn-s" onclick="openCustAuthModal('register')">📝 สมัครสมาชิก</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ══ HISTORY ══ -->
<div class="page" id="page-history">
  <div class="page-hd"><h1>📋 ประวัติการจอง</h1></div>
  <div class="card"><div id="history-list"></div></div>
</div>

<!-- ══ PROFILE ══ -->
<div class="page" id="page-profile">
  <div class="page-hd"><h1>👤 ข้อมูลของฉัน</h1></div>
  <div style="display:grid;gap:12px">
    <div class="card">
      <div class="card-title">✏️ แก้ไขข้อมูล</div>
      <div class="fg"><label class="fl">ชื่อ *</label><input class="fi" id="p-fname" value="ชัยวัฒน์"></div>
      <div class="fg"><label class="fl">นามสกุล *</label><input class="fi" id="p-lname" value="ชูนอง"></div>
      <div class="fg"><label class="fl">เบอร์โทร *</label><input class="fi" id="p-phone" value="012-345-6789"></div>
      <div class="fg"><label class="fl">อีเมล</label><input class="fi" id="p-email" value=""></div>
      <button class="btn btn-p" onclick="saveProfile()">💾 บันทึก</button>
    </div>
    <div class="card">
      <div class="card-title">📊 สรุป</div>
      <div style="text-align:center;padding:14px 0">
        <div style="font-size:2.2rem">👤</div>
        <div style="font-family:'Noto Serif Thai',serif;font-size:1.1rem;font-weight:700;margin:8px 0" id="p-display">ชัยวัฒน์ ชูนอง</div>
      </div>
      <div class="divider"></div>
      <div style="display:grid;gap:7px;font-size:.82rem">
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">การจองทั้งหมด</span><span id="p-total-bk" style="color:var(--gold2);font-weight:600">0</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">ยืนยันแล้ว</span><span id="p-conf-bk" style="color:var(--success);font-weight:600">0</span></div>
      </div>
    </div>
  </div>
</div>

<!-- ══ FLOORPLAN (owner) ══ -->
<div class="page" id="page-floorplan">
  <div class="page-hd"><h1>🗺 ผังร้าน</h1><p>แตะที่นั่งเพื่อปิด/เปิด · เลื่อนดูได้</p></div>
  <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;flex-wrap:wrap">
    <span style="font-size:.82rem;color:var(--muted)">แสดงผังวันที่:</span>
    <div id="fp-date-display" onclick="openFPCalModal()" style="cursor:pointer;padding:7px 14px;border:1px solid var(--gold);border-radius:8px;background:var(--surface2);font-size:.84rem;display:flex;align-items:center;gap:8px;font-weight:600">
      <span>📅</span><span id="fp-date-label">วันนี้</span>
    </div>
  </div>
  <div class="stats-grid">
    <div class="stat" style="--c:var(--success)"><div class="lbl">เปิดอยู่</div><div class="val" id="fp-open" style="color:var(--success)">—</div></div>
    <div class="stat" style="--c:var(--danger)"><div class="lbl">จองแล้ว</div><div class="val" id="fp-taken" style="color:var(--danger)">—</div></div>
    <div class="stat" style="--c:var(--warning)"><div class="lbl">รออนุมัติ</div><div class="val" id="fp-pend" style="color:var(--warning)">—</div></div>
    <div class="stat" style="--c:var(--muted)"><div class="lbl">ปิดอยู่</div><div class="val" id="fp-closed" style="color:var(--muted)">—</div></div>
  </div>
  <div class="card" style="padding:12px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;flex-wrap:wrap;gap:8px">
      <span class="card-title" style="margin:0">📍 ผังร้าน SUNSHINE</span>
      <button class="btn btn-s btn-sm" onclick="openZoneModal()">🔧 จัดการ Zone</button>
    </div>
    <div class="map-scroll" id="owner-map-scroll"><div class="map-inner" id="owner-map-inner"></div></div>
    <div class="legend"><span style="color:var(--success)">● เปิด/ว่าง</span><span style="color:var(--danger)">● จองแล้ว</span><span style="color:var(--warning)">◌ รออนุมัติ</span><span style="color:var(--muted)">✕ ปิดโต๊ะ</span></div>
  </div>
</div>

<!-- ══ ALL BOOKINGS (owner) ══ -->
<div class="page" id="page-all-bookings">
  <div class="page-hd"><h1>📋 รายการจองทั้งหมด</h1></div>
  <div class="card">
    <div style="display:flex;gap:8px;margin-bottom:12px;align-items:center;flex-wrap:wrap">
      <input class="fi" style="flex:1;min-width:130px" placeholder="🔍 ค้นหา..." id="bk-search" oninput="renderAllBk()">
      <select class="fi" style="max-width:130px" id="bk-filter" onchange="renderAllBk()">
        <option value="">ทุกสถานะ</option><option value="pending">รออนุมัติ</option>
        <option value="confirmed">ยืนยันแล้ว</option><option value="cancelled">ยกเลิก</option>
      </select>
      <div id="owner-date-display" onclick="openOwnerCalModal()" style="cursor:pointer;padding:7px 12px;border:1px solid var(--border2);border-radius:7px;background:var(--surface2);font-size:.82rem;display:flex;align-items:center;gap:7px;min-width:150px">
        <span>📅</span><span id="owner-date-label">ทุกวัน</span>
      </div>
      <input type="hidden" id="owner-date-hidden">
      <button class="btn btn-s btn-sm" onclick="clearOwnerDateFilter()">✕ ล้าง</button>
      <span style="font-size:.8rem;color:var(--muted);margin-left:auto">รออนุมัติ: <strong id="pending-count" style="color:var(--warning)">0</strong></span>
    </div>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>รหัส</th><th>ลูกค้า</th><th>เบอร์โทร</th><th>วัน/เวลา</th><th>ที่นั่ง</th><th>คน</th><th>สถานะ</th><th>สลิป</th><th>จัดการ</th></tr></thead>
        <tbody id="all-bk-table"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- ══ MEMBERS ══ -->
<div class="page" id="page-members">
  <div class="page-hd"><h1>👥 สมาชิก</h1></div>
  <div class="card">
    <table class="tbl"><thead><tr><th>ชื่อ</th><th>เบอร์โทร</th><th>อีเมล</th><th>การจอง</th><th>สถานะ</th></tr></thead>
    <tbody id="member-table"></tbody></table>
  </div>
</div>

<!-- ══ SETTINGS ══ -->
<div class="page" id="page-settings">
  <div class="page-hd"><h1>⚙️ ตั้งค่า</h1></div>
  <div style="display:grid;gap:12px">
    <div class="card">
      <div class="card-title">🖼 จัดการโปรโมชัน (สไลด์)
        <button class="btn btn-sm btn-g" style="margin-left:auto" onclick="document.getElementById('promo-upload').click()">+ เพิ่มภาพ</button>
        <input type="file" id="promo-upload" accept="image/*" style="display:none" onchange="addPromoImage(this)">
      </div>
      <div id="promo-edit-list"></div>
    </div>
    <div class="card">
      <div class="card-title">🏪 ข้อมูลร้าน</div>
      <div class="fg"><label class="fl">ชื่อ Event</label><input class="fi" id="shop-name" value="KNOCKOUT"></div>
      <div class="fg"><label class="fl">สถานที่</label><input class="fi" id="shop-location" value="เมืองสงขลา"></div>
      <div class="fr">
        <div class="fg"><label class="fl">เวลาเริ่ม</label><input class="fi" type="time" id="shop-time-start" value="18:00"></div>
        <div class="fg"><label class="fl">เวลาสิ้นสุด</label><input class="fi" type="time" id="shop-time-end" value="22:00"></div>
      </div>
    </div>
    <div class="card">
      <div class="card-title">💳 ระบบชำระเงิน</div>
      <div id="curr-mode-box" style="padding:10px 12px;background:rgba(76,175,130,.1);border:1px solid rgba(76,175,130,.3);border-radius:7px;margin-bottom:14px;font-size:.82rem">
        <div style="font-weight:600;color:var(--success)">โหมดปัจจุบัน: <span id="curr-mode-lbl">🆓 จองฟรี</span></div>
      </div>
      <div class="fg"><label class="fl">เปลี่ยนโหมด</label>
        <select class="fi" id="mode-select" onchange="previewMode()">
          <option value="free">🆓 จองฟรี</option>
          <option value="paid">💰 จองแบบชำระเงิน</option>
        </select>
      </div>
      <div id="paid-config" style="display:none">
        <div class="divider"></div>
        <div class="fg"><label class="fl">ชื่อบัญชี</label><input class="fi" id="acct-name" oninput="refreshQR()"></div>
        <div class="fg"><label class="fl">เลขบัญชี / พร้อมเพย์</label><input class="fi" id="acct-number" oninput="refreshQR()"></div>
        <div class="fg"><label class="fl">ธนาคาร</label>
          <select class="fi" id="acct-bank" onchange="refreshQR()">
            <option>กสิกรไทย (KBANK)</option><option>ไทยพาณิชย์ (SCB)</option>
            <option>กรุงเทพ (BBL)</option><option>กรุงไทย (KTB)</option><option>ทหารไทยธนชาต (TTB)</option>
          </select>
        </div>
        <div style="text-align:center;padding:10px 0">
          <div class="qr-box">
            <canvas id="qr-canvas" width="160" height="160"></canvas>
            <div style="color:#333;font-size:.7rem;margin-top:5px" id="qr-acct-lbl">—</div>
            <div style="color:#666;font-size:.64rem" id="qr-bank-lbl">—</div>
          </div>
        </div>
      </div>
      <button class="btn btn-g btn-full" style="margin-top:8px" onclick="applyMode()">✅ บันทึกการตั้งค่า</button>
    </div>
  </div>
</div>

</div><!-- end content -->
</div><!-- end shell -->

<!-- ═══ BOTTOM NAV Customer ═══ -->
<nav class="bottom-nav" id="bn-customer">
  <button class="bn-item active" onclick="goPageMobile('home',this,'customer')"><span class="bn-icon">🏠</span><span class="bn-label">หน้าหลัก</span></button>
  <button class="bn-item" onclick="goPageMobile('booking',this,'customer')"><span class="bn-icon">🎟</span><span class="bn-label">จองที่นั่ง</span></button>
  <button class="bn-item" onclick="goPageMobile('history',this,'customer')"><span class="bn-icon">📋</span><span class="bn-label">ประวัติ</span><span class="bn-dot" id="bn-hist-dot" style="display:none"></span></button>
  <button class="bn-item" onclick="goPageMobile('profile',this,'customer')"><span class="bn-icon">👤</span><span class="bn-label">โปรไฟล์</span></button>
</nav>
<!-- ═══ BOTTOM NAV Owner ═══ -->
<nav class="bottom-nav" id="bn-owner" style="display:none">
  <button class="bn-item active" onclick="goPageMobile('home',this,'owner')"><span class="bn-icon">🏠</span><span class="bn-label">หน้าหลัก</span></button>
  <button class="bn-item" onclick="goPageMobile('floorplan',this,'owner')"><span class="bn-icon">🗺</span><span class="bn-label">ผังร้าน</span></button>
  <button class="bn-item" onclick="goPageMobile('all-bookings',this,'owner')"><span class="bn-icon">📋</span><span class="bn-label">จอง</span><span class="bn-dot" id="bn-pend-dot" style="display:none"></span></button>
  <button class="bn-item" onclick="goPageMobile('settings',this,'owner')"><span class="bn-icon">⚙️</span><span class="bn-label">ตั้งค่า</span></button>
</nav>

<!-- ═══ CART FLOAT ═══ -->
<div class="cart-float hidden" id="cart-float">
  <div style="flex:1"><div style="font-size:.63rem;color:var(--muted);margin-bottom:3px">ที่นั่งที่เลือก</div><div id="cart-float-seats" style="display:flex;gap:4px;flex-wrap:wrap"></div></div>
  <button class="btn btn-p btn-sm" onclick="openBookModal()">ยืนยัน ›</button>
</div>

<!-- ═══ MODAL: CALENDAR (จองที่นั่ง) ═══ -->
<div class="overlay" id="modal-cal">
  <div class="modal" style="max-width:360px;padding:0;overflow:hidden">
    <div style="background:var(--surface);padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
      <span id="cal-header" style="font-size:.95rem;font-weight:700;color:var(--gold2)">เลือกวันที่จอง</span>
      <button class="modal-close" onclick="closeModal('modal-cal')">✕</button>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 18px 6px">
      <span id="cal-month-label" style="font-weight:700;font-size:.9rem"></span>
      <div style="display:flex;gap:5px">
        <button onclick="calNav(-1)" class="btn btn-s btn-sm">◀</button>
        <button onclick="calNav(1)"  class="btn btn-s btn-sm">▶</button>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(7,1fr);text-align:center;padding:0 12px;gap:2px;margin-bottom:4px">
      <div class="cal-day-hd">จ</div><div class="cal-day-hd">อ</div><div class="cal-day-hd">พ</div>
      <div class="cal-day-hd">พฤ</div><div class="cal-day-hd">ศ</div><div class="cal-day-hd">ส</div>
      <div class="cal-day-hd" style="color:var(--danger)">อา</div>
    </div>
    <div id="cal-grid" class="cal-grid"></div>
  </div>
</div>

<!-- ═══ MODAL: FLOORPLAN CALENDAR ═══ -->
<div class="overlay" id="modal-fp-cal">
  <div class="modal" style="max-width:360px;padding:0;overflow:hidden">
    <div style="background:var(--surface);padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
      <span style="font-size:.95rem;font-weight:700;color:var(--gold2)">📅 เลือกวันดูผังร้าน</span>
      <button class="modal-close" onclick="closeModal('modal-fp-cal')">✕</button>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 18px 6px">
      <span id="fp-cal-month-label" style="font-weight:700;font-size:.9rem"></span>
      <div style="display:flex;gap:5px">
        <button onclick="fpCalNav(-1)" class="btn btn-s btn-sm">◀</button>
        <button onclick="fpCalNav(1)"  class="btn btn-s btn-sm">▶</button>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(7,1fr);text-align:center;padding:0 12px;gap:2px;margin-bottom:4px">
      <div class="cal-day-hd">จ</div><div class="cal-day-hd">อ</div><div class="cal-day-hd">พ</div>
      <div class="cal-day-hd">พฤ</div><div class="cal-day-hd">ศ</div><div class="cal-day-hd">ส</div>
      <div class="cal-day-hd" style="color:var(--danger)">อา</div>
    </div>
    <div id="fp-cal-grid" class="cal-grid"></div>
  </div>
</div>

<!-- ═══ MODAL: OWNER DATE FILTER ═══ -->
<div class="overlay" id="modal-owner-cal">
  <div class="modal" style="max-width:360px;padding:0;overflow:hidden">
    <div style="background:var(--surface);padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
      <span style="font-size:.95rem;font-weight:700;color:var(--gold2)">📅 กรองตามวันที่</span>
      <button class="modal-close" onclick="closeModal('modal-owner-cal')">✕</button>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 18px 6px">
      <span id="owner-cal-month-label" style="font-weight:700;font-size:.9rem"></span>
      <div style="display:flex;gap:5px">
        <button onclick="ownerCalNav(-1)" class="btn btn-s btn-sm">◀</button>
        <button onclick="ownerCalNav(1)"  class="btn btn-s btn-sm">▶</button>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(7,1fr);text-align:center;padding:0 12px;gap:2px;margin-bottom:4px">
      <div class="cal-day-hd">จ</div><div class="cal-day-hd">อ</div><div class="cal-day-hd">พ</div>
      <div class="cal-day-hd">พฤ</div><div class="cal-day-hd">ศ</div><div class="cal-day-hd">ส</div>
      <div class="cal-day-hd" style="color:var(--danger)">อา</div>
    </div>
    <div id="owner-cal-grid" class="cal-grid"></div>
  </div>
</div>

<!-- ═══ MODAL: BOOK CONFIRM ═══ -->
<div class="overlay" id="modal-book">
  <div class="modal">
    <div class="modal-hd"><h2>🎟 ยืนยันการจอง</h2><button class="modal-close" onclick="closeModal('modal-book')">✕</button></div>
    <div id="modal-book-detail" style="font-size:.85rem;display:grid;gap:7px"></div>
    <div id="paid-section" style="display:none;margin-top:14px">
      <div class="divider"></div>
      <div style="text-align:center;margin-bottom:12px">
        <div style="font-size:.82rem;font-weight:600;color:var(--gold2);margin-bottom:8px">📱 โอนเงินผ่าน QR PromptPay</div>
        <div class="qr-box">
          <canvas id="pay-qr-canvas" width="160" height="160"></canvas>
          <div style="color:#333;font-size:.7rem;margin-top:5px" id="pay-acct-name">—</div>
          <div style="color:#666;font-size:.64rem" id="pay-acct-info">—</div>
        </div>
      </div>
      <div class="fg">
        <label class="fl">📎 แนบสลิปการโอนเงิน *</label>
        <div class="slip-zone" onclick="document.getElementById('slip-input').click()">
          <div id="slip-placeholder">📷 คลิกเลือกรูปสลิป</div>
          <img id="slip-preview" style="display:none;max-width:100%;max-height:150px;border-radius:7px;margin-top:8px">
        </div>
        <input type="file" id="slip-input" accept="image/*" style="display:none" onchange="previewSlip(this)">
      </div>
    </div>
    <div class="divider"></div>
    <div style="display:flex;gap:8px;justify-content:flex-end">
      <button class="btn btn-s" onclick="closeModal('modal-book')">ยกเลิก</button>
      <button class="btn btn-p" id="btn-finalize" onclick="finalizeBooking()">✅ ส่งคำขอจอง</button>
    </div>
  </div>
</div>

<!-- ═══ MODAL: APPROVE ═══ -->
<div class="overlay" id="modal-approve">
  <div class="modal" style="max-width:380px">
    <div class="modal-hd"><h2>✅ อนุมัติการจอง</h2><button class="modal-close" onclick="closeModal('modal-approve')">✕</button></div>
    <div id="approve-detail" style="font-size:.85rem;display:grid;gap:7px;margin-bottom:12px"></div>
    <div id="approve-slip-section" style="display:none;margin-bottom:12px">
      <div style="font-size:.77rem;color:var(--muted);margin-bottom:6px">สลิปที่แนบมา:</div>
      <img id="approve-slip-img" style="max-width:100%;border-radius:7px;cursor:pointer" onclick="viewSlipSrc(this.src)">
    </div>
    <div class="divider"></div>
    <div style="display:flex;gap:8px;justify-content:flex-end">
      <button class="btn btn-s" onclick="closeModal('modal-approve')">ปิด</button>
      <button class="btn btn-d btn-sm" id="btn-reject">❌ ปฏิเสธ</button>
      <button class="btn btn-g" id="btn-approve">✅ อนุมัติ</button>
    </div>
  </div>
</div>

<!-- ═══ MODAL: VIEW SLIP ═══ -->
<div class="overlay" id="modal-slip">
  <div class="modal" style="max-width:380px;text-align:center">
    <div class="modal-hd"><h2>🧾 สลิป</h2><button class="modal-close" onclick="closeModal('modal-slip')">✕</button></div>
    <img id="slip-view-img" style="max-width:100%;border-radius:8px">
    <div style="margin-top:10px;display:flex;justify-content:flex-end"><button class="btn btn-s" onclick="closeModal('modal-slip')">ปิด</button></div>
  </div>
</div>

<!-- ═══ MODAL: ZONE MANAGER ═══ -->
<div class="overlay" id="modal-zone">
  <div class="modal">
    <div class="modal-hd"><h2>🔧 จัดการ Zone</h2><button class="modal-close" onclick="closeModal('modal-zone')">✕</button></div>
    <div id="zone-list" style="display:grid;gap:8px"></div>
    <div class="divider"></div>
    <button class="btn btn-s btn-full" onclick="closeModal('modal-zone')">ปิด</button>
  </div>
</div>

<!-- ═══ MODAL: SEAT ACTION ═══ -->
<div class="overlay" id="modal-seat-action">
  <div class="modal" style="max-width:360px">
    <div class="modal-hd"><h2 id="seat-action-title">จัดการที่นั่ง</h2><button class="modal-close" onclick="closeModal('modal-seat-action')">✕</button></div>
    <div id="seat-action-body" style="font-size:.85rem;display:grid;gap:8px;margin-bottom:14px"></div>
    <div class="divider"></div>
    <div id="seat-action-btns" style="display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap"></div>
  </div>
</div>

<div id="toast"></div>

<!-- ═══════════════════════════════════════════
     JAVASCRIPT — ALL-IN-ONE
═══════════════════════════════════════════ -->
<script>
'use strict';
// ══════════════════════════════════════════════════
// CONFIG & STATE
// ══════════════════════════════════════════════════
const API_URL = 'api.php';

async function api(action, body = null) {
  const ctrl = new AbortController();
  const timer = setTimeout(() => ctrl.abort(), 8000);
  try {
    let res;
    if (body) {
      res = await fetch(API_URL, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action, ...body}),
        signal: ctrl.signal
      });
    } else {
      res = await fetch(`${API_URL}?action=${action}`, { signal: ctrl.signal });
    }
    clearTimeout(timer);
    const json = await res.json();
    if (!json.success) throw new Error(json.error || 'API error');
    return json;
  } catch(e) {
    clearTimeout(timer);
    throw e;
  }
}

const S = {
  role: 'customer',
  bookingMode: 'free',
  account: {name:'', number:'', bank:'กสิกรไทย (KBANK)'},
  bookings: [],
  seats: {},
  selectedDate: '',
  cart: [],
  slipData: null,
  promos: [],
  promoIdx: 0,
  promoTimer: null,
};

// ══════════════════════════════════════════════════
// ZONES & TIERS
// ══════════════════════════════════════════════════
const ZONES = {
  ko:{label:'โซนหลังลำโพง (C4–C7)',ids:[]},
  lf:{label:'โซนBAR ใหม่ (ก.1–ก.14)',ids:[]},
  lp:{label:'โซนซ้าย (N46–N59)',ids:[]},
  vvip:{label:'โซนหน้า BAR (สขย.1–2)',ids:[]},
  cm:{label:'โซนกลาง (CM15–CM45)',ids:[]},
  barr:{label:'โซนหน้า BAR 1–6',ids:[]},
  p:{label:'โซนใหม่ P (P1–P33)',ids:[]},
  f:{label:'โซนใหม่ F (F1–F7)',ids:[]},
  l:{label:'โซนใหม่ L (L1–L7)',ids:[]},
  wia:{label:'WALK IN ซ้าย A (A9–A19)',ids:[]},
  wid:{label:'WALK IN ซ้าย D (D9–D19)',ids:[]},
  wib:{label:'WALK IN กลาง WA (WA1–WA8)',ids:[]},
  wie:{label:'WALK IN กลาง WD (WD1–WD8)',ids:[]},
};
const TIERS = {
  ko_pink:{color:'#e91e8c'}, ko_gray:{color:'#9e9e9e'},
  bar_orange:{color:'#ff6d00'}, bar_yellow:{color:'#ffc400'},
  left_purple:{color:'#651fff'}, front_bar:{color:'#e53935'},
  center_green:{color:'#00c853'}, new_cyan:{color:'#00b8d4'},
  walkin:{color:'#1e5bbf'},
};
const SPEAKER_IDS = new Set(['LP_KO','LP_L','LP_R','LP_R2','BAR_V']);
const THAI_MONTHS = ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'];
const THAI_DOW = ['อา','จ','อ','พ','พฤ','ศ','ส'];

// ══════════════════════════════════════════════════
// SEAT INIT
// ══════════════════════════════════════════════════
function initSeat(id, tier, zone) {
  S.seats[id] = {id, tier, zone, taken:false, pending:false, closed:false};
  if (ZONES[zone]) ZONES[zone].ids.push(id);
}
function buildAllSeats() {
  ['C5','C6','C7'].forEach(id=>initSeat(id,'ko_pink','ko'));
  initSeat('sC4','ko_pink','ko'); initSeat('LP_KO','ko_gray','ko'); initSeat('C4','ko_pink','ko');
  ['ก.4','ก.3','ก.2','ก.1','ก.5','ก.6','ก.7','ก.8','ก.14','ก.12','ก.11','ก.10','ก.9'].forEach(id=>initSeat(id,'bar_orange','lf'));
  [59,51,50].forEach(n=>initSeat('N'+n,'left_purple','lp'));
  [52,49].forEach(n=>initSeat('N'+n,'left_purple','lp'));
  [58,53,48,57,54,47,56,55,46].forEach(n=>initSeat('N'+n,'left_purple','lp'));
  initSeat('s55','left_purple','lp'); initSeat('s46','left_purple','lp');
  initSeat('LP_L','ko_gray','vvip'); initSeat('LP_R','ko_gray','vvip');
  initSeat('s1','front_bar','vvip'); initSeat('s2','front_bar','vvip'); initSeat('LP_R2','ko_gray','vvip');
  ['BR1','BR2','BR3','BR4','BR5','BR6'].forEach(id=>initSeat(id,'front_bar','barr'));
  initSeat('BAR_V','bar_yellow','barr');
  [41,40,31,30,21,20,42,39,32,29,22,19,43,38,33,28,23,18,44,37,34,27,24,17,45,36,35,26,25,16].forEach(n=>initSeat('CM'+n,'center_green','cm'));
  ['sCM45','sCM36','sCM35','sCM26','sCM25','CM15'].forEach(id=>initSeat(id,'center_green','cm'));
  ['CR10','CR11','CR12','CR14'].forEach(id=>initSeat(id,'center_green','cm'));
  [1,8,9,17,18,25,26,33,2,7,10,16,19,24,27,32,3,6,11,15,20,23,28,31,4,5,12,14,21,22,29,30].forEach(n=>initSeat('P'+n,'new_cyan','p'));
  [1,2,3,4,5,6,7].forEach(n=>{initSeat('F'+n,'new_cyan','f'); initSeat('L'+n,'new_cyan','l');});
  [19,18,17,16,15,14,12,11,10,9].forEach(n=>{initSeat('A'+n,'walkin','wia'); initSeat('D'+n,'walkin','wid');});
  [8,7,6,5,4,3,2,1].forEach(n=>{initSeat('WA'+n,'walkin','wib'); initSeat('WD'+n,'walkin','wie');});
}
function lbl(id) {
  const m={'sC4':'ส.C4','LP_KO':'ลำโพง','LP_L':'ลำโพง','LP_R':'ลำโพง','LP_R2':'ลำโพง','s1':'สข1','s2':'สข2','s55':'ส.55','s46':'ส.46','sCM45':'ส.45','sCM36':'ส.36','sCM35':'ส.35','sCM26':'ส.26','sCM25':'ส.25','BAR_V':'BAR'};
  if(m[id]) return m[id];
  if(id.startsWith('CM')||id.startsWith('CR')) return id.slice(2);
  if(id.startsWith('WA')) return 'A'+id.slice(2);
  if(id.startsWith('WD')) return 'D'+id.slice(2);
  if(id.startsWith('BR')) return id.slice(2);
  if(id.startsWith('N')) return id.slice(1);
  return id;
}

// ══════════════════════════════════════════════════
// MAP BUILDER
// ══════════════════════════════════════════════════
const ZONE_SEAT_ORDER = {
  ko:[['C5','C6','C7'],['sC4','LP_KO','C4']],
  lf:[['ก.4','ก.3','ก.2','ก.1'],['ก.5','ก.6','ก.7','ก.8'],['ก.14','ก.12','ก.11','ก.10','ก.9']],
  lp:[['N59','N51','N50'],['N52','N49'],['N58','N53','N48'],['N57','N54','N47'],['N56','N55','N46'],['s55','s46']],
  vvip:[['LP_L','LP_R','s1','s2','LP_R2']],
  cm:[['CM41','CM40','CM31','CM30','CM21','CM20','CR10'],['CM42','CM39','CM32','CM29','CM22','CM19','CR11'],['CM43','CM38','CM33','CM28','CM23','CM18','CR12'],['CM44','CM37','CM34','CM27','CM24','CM17'],['CM45','CM36','CM35','CM26','CM25','CM16','CR14'],['sCM45','sCM36','sCM35','sCM26','sCM25','CM15']],
  barr:[['BR1','BR2'],['BR3','BR4'],['BR5','BR6']],
  p:[['P1','P8','P9','P17','P18','P25','P26','P33'],['P2','P7','P10','P16','P19','P24','P27','P32'],['P3','P6','P11','P15','P20','P23','P28','P31'],['P4','P5','P12','P14','P21','P22','P29','P30']],
  f:[['F1','F2','F3','F4','F5','F6','F7']],
  l:[['L1','L2','L3','L4','L5','L6','L7']],
  wia:[['A19','A18','A17','A16','A15','A14','A12','A11','A10','A9']],
  wid:[['D19','D18','D17','D16','D15','D14','D12','D11','D10','D9']],
  wib:[['WA8','WA7','WA6','WA5','WA4','WA3','WA2','WA1']],
  wie:[['WD8','WD7','WD6','WD5','WD4','WD3','WD2','WD1']],
};

function buildMapHTML(mode) {
  const wrap = document.createElement('div');
  wrap.style.cssText = 'min-width:960px;width:max-content;';
  function zWrap(zone, dir, color, label) {
    const d=document.createElement('div');
    d.style.cssText=`border:2px solid ${color};border-radius:9px;padding:7px 9px;background:${color}0d;`;
    d.innerHTML=`<div class="zlbl" style="color:${color}">${label}</div>`;
    const c=document.createElement('div');
    c.id=`${mode}-z-${zone}`;
    c.style.cssText=`display:flex;${dir==='col'?'flex-direction:column;':''}gap:3px;`;
    d.appendChild(c); return d;
  }
  // ROW 0
  const r0=document.createElement('div');
  r0.style.cssText='display:flex;justify-content:center;align-items:flex-start;gap:22px;margin-bottom:10px;';
  // KO
  const koW=document.createElement('div'); koW.style.cssText='flex-shrink:0;display:flex;flex-direction:column;gap:5px;';
  const toilet=document.createElement('div'); toilet.style.cssText='background:#111;border:2px solid #444;border-radius:7px;padding:7px 14px;text-align:center;font-size:.75rem;font-weight:700;color:#ccc;'; toilet.textContent='🚻 ห้องน้ำ';
  koW.appendChild(toilet); koW.appendChild(zWrap('ko','col','#e91e8c','โซนหลังลำโพง'));
  // Stage
  const stageBox=document.createElement('div');
  stageBox.style.cssText='border:2px solid #f48fb1;border-radius:11px;padding:10px 16px;background:rgba(244,143,177,.04);display:flex;flex-direction:column;align-items:center;gap:7px;';
  const stage=document.createElement('div'); stage.style.cssText='background:#1a3a1a;border:2px solid #4caf50;border-radius:11px;padding:18px 62px;font-size:1.2rem;font-weight:900;color:#4caf50;letter-spacing:.06em;'; stage.textContent='เวที';
  const vvipC=document.createElement('div'); vvipC.id=`${mode}-z-vvip`; vvipC.style.cssText='display:flex;gap:4px;align-items:center;';
  stageBox.appendChild(stage); stageBox.appendChild(vvipC);
  // BARR
  const barrW=document.createElement('div'); barrW.style.cssText='flex-shrink:0;display:flex;gap:4px;align-items:stretch;';
  const barLbl1=document.createElement('div'); barLbl1.style.cssText='writing-mode:vertical-rl;transform:rotate(180deg);background:#ffc400;border-radius:7px;padding:12px 6px;color:#000;font-size:.7rem;font-weight:900;display:flex;align-items:center;justify-content:center;'; barLbl1.textContent='BAR';
  barrW.appendChild(zWrap('barr','col','#e53935','โซนหน้า BAR')); barrW.appendChild(barLbl1);
  r0.appendChild(koW); r0.appendChild(stageBox); r0.appendChild(barrW);
  // ROW 1
  const r1=document.createElement('div'); r1.style.cssText='display:flex;gap:10px;align-items:flex-start;';
  const lfW=document.createElement('div'); lfW.style.cssText='flex-shrink:0;display:flex;gap:4px;align-items:stretch;';
  const barLbl2=document.createElement('div'); barLbl2.style.cssText='writing-mode:vertical-rl;transform:rotate(180deg);background:#ffc400;border-radius:7px;padding:12px 6px;color:#000;font-size:.7rem;font-weight:900;display:flex;align-items:center;justify-content:center;'; barLbl2.textContent='BAR';
  lfW.appendChild(barLbl2); lfW.appendChild(zWrap('lf','col','#ff6d00','โซนBAR ใหม่'));
  const lpW=document.createElement('div'); lpW.style.cssText='flex-shrink:0;'; lpW.appendChild(zWrap('lp','col','#651fff','โซนซ้าย'));
  const cmW=document.createElement('div'); cmW.style.cssText='flex:1;min-width:220px;'; cmW.appendChild(zWrap('cm','col','#00c853','โซนกลาง'));
  const pBox=document.createElement('div');
  pBox.style.cssText='flex-shrink:0;border:2px solid #00b8d4;border-radius:9px;padding:7px 9px;background:rgba(0,184,212,.04);';
  pBox.innerHTML='<div class="zlbl" style="color:#00b8d4">โซนใหม่ P / F / L</div>';
  const pC=document.createElement('div'); pC.id=`${mode}-z-p`; pC.style.cssText='display:flex;flex-direction:column;gap:3px;';
  const fDiv=document.createElement('div'); fDiv.style.cssText='border-top:1px solid rgba(0,184,212,.2);padding-top:4px;margin-top:4px;';
  const fC=document.createElement('div'); fC.id=`${mode}-z-f`; fC.style.cssText='display:flex;gap:3px;'; fDiv.appendChild(fC);
  const lDiv=document.createElement('div'); lDiv.style.cssText='border-top:1px solid rgba(0,184,212,.2);padding-top:4px;margin-top:4px;';
  const lC=document.createElement('div'); lC.id=`${mode}-z-l`; lC.style.cssText='display:flex;gap:3px;'; lDiv.appendChild(lC);
  pBox.appendChild(pC); pBox.appendChild(fDiv); pBox.appendChild(lDiv);
  r1.appendChild(lfW); r1.appendChild(lpW); r1.appendChild(cmW); r1.appendChild(pBox);
  // ROW 2 WALK IN
  const r2=document.createElement('div'); r2.style.cssText='display:flex;gap:10px;margin-top:10px;';
  const wi1=document.createElement('div'); wi1.style.cssText='border:2px solid #42a5f5;border-radius:9px;padding:6px 9px;background:rgba(21,101,192,.07);flex:1;';
  wi1.innerHTML='<div class="zlbl" style="color:#90caf9">WALK IN ซ้าย</div>';
  const wiaC=document.createElement('div'); wiaC.id=`${mode}-z-wia`; wiaC.style.cssText='display:flex;gap:3px;margin-bottom:3px;flex-wrap:wrap;';
  const widC=document.createElement('div'); widC.id=`${mode}-z-wid`; widC.style.cssText='display:flex;gap:3px;flex-wrap:wrap;';
  wi1.appendChild(wiaC); wi1.appendChild(widC);
  const wi2=document.createElement('div'); wi2.style.cssText='border:2px solid #42a5f5;border-radius:9px;padding:6px 9px;background:rgba(21,101,192,.07);flex:1;';
  wi2.innerHTML='<div class="zlbl" style="color:#90caf9">WALK IN กลาง</div>';
  const wibC=document.createElement('div'); wibC.id=`${mode}-z-wib`; wibC.style.cssText='display:flex;gap:3px;margin-bottom:3px;flex-wrap:wrap;';
  const wieC=document.createElement('div'); wieC.id=`${mode}-z-wie`; wieC.style.cssText='display:flex;gap:3px;flex-wrap:wrap;';
  wi2.appendChild(wibC); wi2.appendChild(wieC);
  r2.appendChild(wi1); r2.appendChild(wi2);
  const ent=document.createElement('div'); ent.style.cssText='text-align:center;margin-top:8px;font-size:.7rem;color:var(--gold2);font-weight:700;letter-spacing:.1em;'; ent.textContent='▼ ทางเข้า ▼';
  wrap.appendChild(r0); wrap.appendChild(r1); wrap.appendChild(r2); wrap.appendChild(ent);
  return wrap;
}

function createSeatEl(id, mode) {
  const s=S.seats[id]; if(!s) return null;
  const t=TIERS[s.tier];
  const isSPK=SPEAKER_IDS.has(id);
  const el=document.createElement('div');
  el.textContent=lbl(id); el.dataset.sid=id; el.title=id;
  if(isSPK){
    el.className='spk';
    el.style.cssText=`border-color:${t.color};background:${t.color}18;color:${t.color};`;
    return el;
  }
  if(mode==='customer'){
    let cls='seat';
    if(s.closed) cls+=' closed';
    else if(s.taken&&!s.pending) cls+=' taken';
    else if(s.pending) cls+=' pending-s';
    if(S.cart.includes(id)) cls+=' selected';
    // ที่นั่งว่าง: ถ้าไม่ login ให้ใส่ class guest-lock แทน
    if(!s.closed&&!s.taken&&!s.pending){
      if(getCurrentCust()){
        cls+=''; // ปกติ
        el.addEventListener('click',()=>toggleCart(id));
      } else {
        cls+=' guest-lock';
        el.addEventListener('click',()=>promptLoginFromSeat());
      }
    }
    el.className=cls;
    el.style.cssText=`border-color:${t.color};background:${t.color}${s.closed?'08':(s.taken||s.pending)?'15':'55'};`;
  } else {
    let cls='fp-seat';
    if(s.closed) cls+=' fp-closed';
    else if(s.pending) cls+=' fp-pending';
    else if(s.taken&&!s.pending) cls+=' fp-taken';
    el.className=cls;
    el.style.cssText=`border-color:${t.color};background:${t.color}${s.closed?'08':s.taken?'15':'55'};`;
    el.addEventListener('click',()=>openSeatAction(id));
  }
  return el;
}

function populateMap(mode) {
  Object.keys(ZONE_SEAT_ORDER).forEach(zone=>{
    const cont=document.getElementById(`${mode}-z-${zone}`); if(!cont) return;
    cont.innerHTML='';
    ZONE_SEAT_ORDER[zone].forEach(rowIds=>{
      const row=document.createElement('div'); row.style.cssText='display:flex;gap:3px;';
      rowIds.forEach(id=>{ if(!S.seats[id]) return; const el=createSeatEl(id,mode); if(el) row.appendChild(el); });
      cont.appendChild(row);
    });
  });
}

function rebuildCustomerMap() {
  const el=document.getElementById('cust-map-inner'); if(!el) return;
  el.innerHTML=''; el.appendChild(buildMapHTML('customer')); populateMap('customer');
  applyDimEffect();
}
function rebuildOwnerMap() {
  const el=document.getElementById('owner-map-inner'); if(!el) return;
  el.innerHTML=''; el.appendChild(buildMapHTML('owner')); populateMap('owner');
}
function refreshOwnerSeatEl(id) {
  const el=document.querySelector(`#owner-map-inner [data-sid="${id}"]`);
  if(el) el.replaceWith(createSeatEl(id,'owner'));
}

// ══════════════════════════════════════════════════
// PER-DATE SEAT STATE
// ══════════════════════════════════════════════════
const closedByDate = {};
function getClosedForDate(date) {
  if(!closedByDate[date]) closedByDate[date]={};
  return closedByDate[date];
}
function applyDateSeats(date) {
  Object.values(S.seats).forEach(s=>{s.taken=false;s.pending=false;s.closed=false;});
  const dc=closedByDate[date]||{};
  Object.keys(dc).forEach(sid=>{ if(S.seats[sid]) S.seats[sid].closed=dc[sid]||false; });
  S.bookings.forEach(b=>{
    if(b.date!==date) return;
    b.seats.forEach(sid=>{
      if(!S.seats[sid]) return;
      if(b.status==='pending')   {S.seats[sid].taken=true;S.seats[sid].pending=true;}
      if(b.status==='confirmed') {S.seats[sid].taken=true;S.seats[sid].pending=false;}
    });
  });
}
async function switchDate(dateISO) {
  S.cart.length=0;
  S.selectedDate=dateISO;
  await loadDateData(dateISO);
  applyDateSeats(dateISO);
  rebuildCustomerMap(); rebuildOwnerMap();
  renderCart(); updateSeatStats(); updateFPStats();
}
function reApplyCurrentDate() {
  applyDateSeats(S.selectedDate);
  rebuildCustomerMap(); rebuildOwnerMap();
  updateSeatStats(); updateFPStats();
}

// ══════════════════════════════════════════════════
// CART — direction-aware selection + dim effect
// ══════════════════════════════════════════════════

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

function isValidDirection(newId) {
  if (!S.cart.length) return true;
  if (!SEAT_POS) buildSeatPos();
  const np = SEAT_POS[newId]; if (!np) return true;
  for (const cid of S.cart) {
    const cp = SEAT_POS[cid]; if (!cp) continue;
    if (cp.zone !== np.zone) { toast('ไม่สามารถเลือกข้ามโซนได้','warn'); return false; }
  }
  const isCM = (np.zone === 'cm' || np.zone === 'lp');
  if (isCM) {
    const refCol = SEAT_POS[S.cart[0]].col;
    if (np.col !== refCol) { toast('โซนนี้: เลือกแนวตั้งเท่านั้น (คอลัมน์เดียวกัน)','warn'); return false; }
    const rows = S.cart.map(id => SEAT_POS[id].row).sort((a,b)=>a-b);
    if (np.row !== rows[0]-1 && np.row !== rows[rows.length-1]+1) { toast('ต้องเลือกโต๊ะที่ติดกันในแนวตั้ง','warn'); return false; }
  } else {
    const refRow = SEAT_POS[S.cart[0]].row;
    if (np.row !== refRow) { toast('โซนนี้: เลือกแนวนอนเท่านั้น (แถวเดียวกัน)','warn'); return false; }
    const cols = S.cart.map(id => SEAT_POS[id].col).sort((a,b)=>a-b);
    if (np.col !== cols[0]-1 && np.col !== cols[cols.length-1]+1) { toast('ต้องเลือกโต๊ะที่ติดกันในแนวนอน','warn'); return false; }
  }
  return true;
}

function applyDimEffect() {
  if (!SEAT_POS) buildSeatPos();
  const allEls = document.querySelectorAll('#cust-map-inner [data-sid]');
  if (!S.cart.length) {
    allEls.forEach(el => { el.style.opacity=''; el.style.filter=''; el.style.pointerEvents=''; });
    return;
  }
  const firstPos = SEAT_POS[S.cart[0]];
  if (!firstPos) { allEls.forEach(el => { el.style.opacity=''; el.style.filter=''; el.style.pointerEvents=''; }); return; }
  const activeZone = firstPos.zone;
  const isCM = (activeZone === 'cm' || activeZone === 'lp');
  const activeKey = isCM ? firstPos.col : firstPos.row;
  allEls.forEach(el => {
    const sid = el.dataset.sid; if (!sid || !SEAT_POS[sid]) return;
    if (SPEAKER_IDS.has(sid)) return;
    const pos = SEAT_POS[sid];
    const shouldDim = pos.zone !== activeZone || (isCM ? pos.col !== activeKey : pos.row !== activeKey);
    if (shouldDim) { el.style.opacity='0.12'; el.style.filter='grayscale(0.85)'; el.style.pointerEvents='none'; }
    else           { el.style.opacity='';     el.style.filter='';                el.style.pointerEvents=''; }
  });
}

function toggleCart(id) {
  // Guard: ต้อง login ก่อนเลือกที่นั่ง
  if(!getCurrentCust()){ promptLoginFromSeat(); return; }
  const s=S.seats[id]; if(!s||s.taken||s.pending||s.closed) return;
  const idx=S.cart.indexOf(id);
  if (idx >= 0) {
    if (!SEAT_POS) buildSeatPos();
    const np = SEAT_POS[id];
    if (np && S.cart.length > 1) {
      const isCM = (np.zone === 'cm' || np.zone === 'lp');
      if (isCM) {
        const rows = S.cart.map(i=>SEAT_POS[i].row).sort((a,b)=>a-b);
        if (np.row !== rows[0] && np.row !== rows[rows.length-1]) { toast('ถอดได้เฉพาะที่นั่งหัวหรือท้ายเท่านั้น','warn'); return; }
      } else {
        const cols = S.cart.map(i=>SEAT_POS[i].col).sort((a,b)=>a-b);
        if (np.col !== cols[0] && np.col !== cols[cols.length-1]) { toast('ถอดได้เฉพาะที่นั่งหัวหรือท้ายเท่านั้น','warn'); return; }
      }
    }
    S.cart.splice(idx, 1);
  } else {
    if (S.cart.length >= 6) { toast('เลือกได้สูงสุด 6 ที่นั่ง','warn'); return; }
    if (!isValidDirection(id)) return;
    S.cart.push(id);
  }
  rebuildCustomerMap();
  renderCart();
}
function renderCart() {
  const cl=document.getElementById('cart-list');
  const ct=document.getElementById('cart-total');
  const btn=document.getElementById('btn-book');
  const cfEl=document.getElementById('cart-float');
  const cff=document.getElementById('cart-float-seats');
  if(!S.cart.length){
    cl.innerHTML='<span style="color:var(--muted)">ยังไม่ได้เลือกที่นั่ง</span>';
    ct.style.display='none'; btn.disabled=true;
    cfEl.classList.add('hidden'); return;
  }
  const maxP=S.cart.length*5;
  cl.innerHTML=S.cart.map(id=>{
    const t=TIERS[S.seats[id].tier];
    return `<div style="display:flex;align-items:center;gap:7px;padding:5px 0;border-bottom:1px solid var(--border)">
      <span style="padding:2px 7px;border-radius:4px;background:${t.color}33;border:1px solid ${t.color};color:#fff;font-size:.72rem;font-weight:700">${id}</span>
      <span style="flex:1;font-size:.74rem;color:var(--muted)">${S.bookingMode==='paid'?'ชำระเงิน':'ฟรี'}</span>
      <button onclick="toggleCart('${id}')" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:.88rem;padding:2px">✕</button>
    </div>`;
  }).join('');
  cl.innerHTML+=`<div style="margin-top:6px;padding:5px 8px;background:rgba(0,200,83,.08);border:1px solid rgba(0,200,83,.2);border-radius:6px;font-size:.74rem;color:var(--success)">👥 รองรับสูงสุด <strong>${maxP} คน</strong></div>`;
  ct.style.display='flex';
  document.getElementById('cart-amt').textContent=S.bookingMode==='paid'?'(โอนเงิน)':'🆓 ฟรี';
  btn.disabled=false;
  cfEl.classList.remove('hidden');
  cff.innerHTML=S.cart.map(id=>`<span class="cart-chip">${id}</span>`).join('');
  updateSeatStats();
  const inp=document.getElementById('b-persons');
  if(inp){inp.max=maxP; if(parseInt(inp.value)>maxP) inp.value=maxP;}
}
function validatePersons(input) {
  const max=Math.max(1,S.cart.length)*5;
  if(parseInt(input.value)>max){input.value=max;toast(`จำนวนคนสูงสุด ${max} คน`,'warn');}
  if(parseInt(input.value)<1||isNaN(parseInt(input.value))) input.value=1;
}
function updateSeatStats() {
  const all=Object.values(S.seats).filter(s=>!s.closed);
  document.getElementById('vs-total').textContent=all.length;
  document.getElementById('vs-avail').textContent=all.filter(s=>!s.taken&&!s.pending).length;
  document.getElementById('vs-taken').textContent=all.filter(s=>s.taken||s.pending).length;
}

// ══════════════════════════════════════════════════
// BOOKING FLOW
// ══════════════════════════════════════════════════
function openBookModal() {
  if(!S.cart.length) return;
  const name=document.getElementById('b-name').value.trim();
  const phone=document.getElementById('b-phone').value.trim();
  const date=document.getElementById('b-date').value;
  if(!name){toast('กรุณาระบุชื่อผู้จอง','warn');return;}
  if(!phone){toast('กรุณาระบุเบอร์โทร','warn');return;}
  if(!date){toast('กรุณาเลือกวันที่จอง','warn');return;}
  const dateLabel=document.getElementById('b-date-label').textContent;
  const time=document.getElementById('b-time').value;
  const persons=document.getElementById('b-persons').value;
  const note=document.getElementById('b-note').value;
  document.getElementById('modal-book-detail').innerHTML=`
    <div style="font-size:.77rem;color:var(--muted);margin-bottom:3px">ที่นั่งที่เลือก</div>
    <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:8px">
      ${S.cart.map(id=>{const t=TIERS[S.seats[id].tier];return `<span style="padding:3px 8px;border-radius:4px;border:1px solid ${t.color};color:${t.color};font-size:.74rem;font-weight:700">${id}</span>`;}).join('')}
    </div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">ชื่อผู้จอง</span><span>${name}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">เบอร์โทร</span><span>${phone}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">วันที่</span><span>${dateLabel}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">เวลา</span><span>${time}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">จำนวนคน</span><span>${persons} คน</span></div>
    ${note?`<div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">หมายเหตุ</span><span>${note}</span></div>`:''}
    <div style="padding:7px 10px;background:rgba(232,185,106,.1);border:1px solid rgba(232,185,106,.3);border-radius:6px;font-size:.76rem;color:var(--warning);margin-top:4px">⏳ รอเจ้าของร้านอนุมัติ</div>
  `;
  const ps=document.getElementById('paid-section');
  if(S.bookingMode==='paid'){
    ps.style.display='';
    document.getElementById('pay-acct-name').textContent=S.account.name;
    document.getElementById('pay-acct-info').textContent=S.account.bank+' · '+S.account.number;
    drawQR('pay-qr-canvas',S.account.number);
    S.slipData=null;
    document.getElementById('slip-preview').style.display='none';
    document.getElementById('slip-placeholder').style.display='';
    document.getElementById('slip-input').value='';
    document.getElementById('btn-finalize').disabled=true;
  } else {
    ps.style.display='none';
    document.getElementById('btn-finalize').disabled=false;
  }
  openModal('modal-book');
}
function previewSlip(input) {
  if(!input.files[0]) return;
  const reader=new FileReader();
  reader.onload=e=>{
    S.slipData=e.target.result;
    const img=document.getElementById('slip-preview');
    img.src=S.slipData; img.style.display='block';
    document.getElementById('slip-placeholder').style.display='none';
    document.getElementById('btn-finalize').disabled=false;
    toast('แนบสลิปสำเร็จ ✓','ok');
  };
  reader.readAsDataURL(input.files[0]);
}
async function finalizeBooking() {
  if(S.bookingMode==='paid'&&!S.slipData){toast('กรุณาแนบสลิปก่อน','warn');return;}
  const btn=document.getElementById('btn-finalize');
  btn.disabled=true; btn.textContent='⏳ กำลังบันทึก…';
  const bookingData={
    customer:document.getElementById('b-name').value.trim()||'ผู้จอง',
    phone:document.getElementById('b-phone').value.trim()||'-',
    date:document.getElementById('b-date').value,
    dateLabel:document.getElementById('b-date-label').textContent,
    time:document.getElementById('b-time').value,
    persons:parseInt(document.getElementById('b-persons').value)||1,
    note:document.getElementById('b-note').value,
    seats:[...S.cart],
    mode:S.bookingMode,
    slip:S.slipData,
  };
  try {
    const res=await api('create_booking',bookingData);
    S.bookings.unshift({...bookingData,id:res.id,status:'pending',slip:S.slipData,mode:res.mode||S.bookingMode});
    S.cart.length=0; S.slipData=null;
    reApplyCurrentDate(); closeModal('modal-book');
    renderCart(); renderHistory(); renderAllBk(); updateBadges(); updateSeatStats(); updateFPStats(); updateHomeStats();
    toast(`ส่งคำขอจอง ${res.id} · รอเจ้าของร้านอนุมัติ ⏳`,'ok');
  } catch(e) {
    toast('❌ บันทึกล้มเหลว: '+(e.message||'ผิดพลาด'),'warn');
  } finally {
    btn.disabled=false; btn.textContent='✅ ส่งคำขอจอง';
  }
}

// ══════════════════════════════════════════════════
// APPROVE / REJECT
// ══════════════════════════════════════════════════
function openApprove(id) {
  const b=S.bookings.find(x=>x.id===id); if(!b) return;
  document.getElementById('approve-detail').innerHTML=`
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">รหัส</span><strong style="color:var(--gold2)">${b.id}</strong></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">ลูกค้า</span><span>${b.customer}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">เบอร์โทร</span><span>${b.phone||'-'}</span></div>
    <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">วัน/เวลา</span><span>${b.dateLabel||b.date} ${b.time}</span></div>
    <div><span style="color:var(--muted);font-size:.77rem">ที่นั่ง</span><br>
      <div style="display:flex;flex-wrap:wrap;gap:4px;margin-top:4px">
        ${b.seats.map(sid=>{const t=TIERS[S.seats[sid]?.tier]||{color:'#888'};return `<span style="padding:2px 7px;border-radius:4px;border:1px solid ${t.color};color:${t.color};font-size:.72rem;font-weight:700">${sid}</span>`;}).join('')}
      </div>
    </div>
    <div style="padding:6px 10px;background:${b.mode==='paid'?'rgba(74,144,217,.1)':'rgba(76,175,130,.1)'};border:1px solid ${b.mode==='paid'?'rgba(74,144,217,.3)':'rgba(76,175,130,.3)'};border-radius:6px;font-size:.77rem;color:${b.mode==='paid'?'var(--info)':'var(--success)'}">
      ${b.mode==='paid'?'💳 ชำระเงิน':'🆓 จองฟรี'}
    </div>`;
  const slipSec=document.getElementById('approve-slip-section');
  if(b.slip){slipSec.style.display='';document.getElementById('approve-slip-img').src=b.slip;}
  else slipSec.style.display='none';
  document.getElementById('btn-approve').onclick=()=>doApprove(id);
  document.getElementById('btn-reject').onclick=()=>doReject(id);
  openModal('modal-approve');
}
async function doApprove(id) {
  try {
    await api('update_booking_status',{id,status:'confirmed'});
    S.bookings.find(x=>x.id===id).status='confirmed';
    reApplyCurrentDate(); closeModal('modal-approve');
    renderAllBk(); renderHistory(); updateBadges(); updateFPStats(); updateHomeStats(); updateSeatStats();
    toast(`อนุมัติ ${id} ✅`,'ok');
  } catch(e){toast('❌ อัปเดตล้มเหลว','warn');}
}
async function doReject(id) {
  try {
    await api('update_booking_status',{id,status:'cancelled'});
    S.bookings.find(x=>x.id===id).status='cancelled';
    reApplyCurrentDate(); closeModal('modal-approve');
    renderAllBk(); renderHistory(); updateBadges(); updateFPStats(); updateSeatStats(); updateHomeStats();
    toast(`ปฏิเสธ ${id}`,'warn');
  } catch(e){toast('❌ อัปเดตล้มเหลว','warn');}
}
async function cancelBookingById(id) {
  const b=S.bookings.find(x=>x.id===id); if(!b||b.status==='cancelled') return;
  try {
    await api('update_booking_status',{id,status:'cancelled'});
    b.status='cancelled';
    reApplyCurrentDate(); renderAllBk(); renderHistory(); updateBadges(); updateFPStats(); updateSeatStats(); updateHomeStats();
    toast(`ยกเลิก ${id} แล้ว`,'ok');
  } catch(e){}
}

// ══════════════════════════════════════════════════
// OWNER: SEAT & ZONE
// ══════════════════════════════════════════════════
function openSeatAction(id) {
  const s=S.seats[id]; const t=TIERS[s.tier];
  document.getElementById('seat-action-title').textContent=`จัดการที่นั่ง ${id}`;
  document.getElementById('seat-action-body').innerHTML=`
    <div style="display:flex;align-items:center;gap:9px">
      <span style="padding:3px 10px;border-radius:5px;background:${t.color}22;border:1px solid ${t.color};color:${t.color};font-size:.83rem;font-weight:700">${id}</span>
      <span class="pill ${s.closed?'cancelled':s.pending?'pending':s.taken?'cancelled':'confirmed'}">${s.closed?'🚫 ปิดอยู่':s.pending?'⏳ รออนุมัติ':s.taken?'🔴 จองแล้ว':'🟢 ว่าง'}</span>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:.81rem"><span style="color:var(--muted)">Zone</span><span>${ZONES[s.zone]?.label||s.zone}</span></div>`;
  const btns=document.getElementById('seat-action-btns'); btns.innerHTML='';
  const cl=document.createElement('button'); cl.className='btn btn-s btn-sm'; cl.textContent='ปิด'; cl.onclick=()=>closeModal('modal-seat-action'); btns.appendChild(cl);
  if(s.closed){
    const ob=document.createElement('button'); ob.className='btn btn-g'; ob.textContent='✅ เปิดที่นั่งนี้';
    ob.onclick=()=>setSeatClosed(id,false); btns.appendChild(ob);
  } else if(!s.taken&&!s.pending){
    const cb=document.createElement('button'); cb.className='btn btn-d'; cb.textContent='🚫 ปิดที่นั่งนี้';
    cb.onclick=()=>setSeatClosed(id,true); btns.appendChild(cb);
  }
  openModal('modal-seat-action');
}
async function setSeatClosed(id,closed) {
  if(!S.selectedDate){toast('กรุณาเลือกวันที่ก่อน','warn');return;}
  const dc=getClosedForDate(S.selectedDate);
  dc[id]=closed; S.seats[id].closed=closed;
  if(closed&&S.cart.includes(id)){S.cart.splice(S.cart.indexOf(id),1);renderCart();}
  rebuildCustomerMap(); refreshOwnerSeatEl(id);
  updateFPStats(); updateSeatStats(); closeModal('modal-seat-action');
  toast(closed?`ปิดที่นั่ง ${id} แล้ว`:`เปิดที่นั่ง ${id} แล้ว ✓`, closed?'warn':'ok');
  try { await api('set_seat_closed',{date:S.selectedDate,seatId:id,closed:closed?1:0}); }
  catch(e){ toast('⚠️ บันทึกลง DB ล้มเหลว','warn'); }
}
function openZoneModal() {
  document.getElementById('zone-list').innerHTML=Object.entries(ZONES).map(([key,z])=>{
    const total=z.ids.length;
    const closed=z.ids.filter(id=>S.seats[id]?.closed).length;
    const allClosed=closed===total&&total>0;
    return `<div style="display:flex;align-items:center;gap:9px;padding:10px 12px;background:var(--surface2);border:1px solid var(--border);border-radius:8px">
      <div style="flex:1"><div style="font-weight:600;font-size:.83rem">${z.label}</div>
      <div style="font-size:.7rem;color:var(--muted);margin-top:2px">${total} ที่ · ปิดอยู่ ${closed} ที่</div></div>
      <button class="btn btn-g btn-sm" ${allClosed?'':'style="opacity:.45"'} onclick="setZoneClosed('${key}',false)">✅ เปิด</button>
      <button class="btn btn-d btn-sm" ${allClosed?'style="opacity:.45"':''} onclick="setZoneClosed('${key}',true)">🚫 ปิด</button>
    </div>`;
  }).join('');
  openModal('modal-zone');
}
async function setZoneClosed(zone,closed) {
  if(!S.selectedDate){toast('กรุณาเลือกวันที่ก่อน','warn');return;}
  const dc=getClosedForDate(S.selectedDate);
  ZONES[zone].ids.forEach(id=>{
    dc[id]=closed; S.seats[id].closed=closed;
    if(closed&&S.cart.includes(id)) S.cart.splice(S.cart.indexOf(id),1);
  });
  renderCart(); rebuildCustomerMap(); rebuildOwnerMap();
  updateFPStats(); updateSeatStats(); openZoneModal();
  toast(closed?`ปิด Zone ${ZONES[zone].label} แล้ว`:`เปิด Zone ${ZONES[zone].label} แล้ว ✓`, closed?'warn':'ok');
  try { await api('set_zone_closed',{date:S.selectedDate,seatIds:ZONES[zone].ids,closed:closed?1:0}); }
  catch(e){ toast('⚠️ บันทึก Zone ลง DB ล้มเหลว','warn'); }
}
function updateFPStats() {
  const all=Object.values(S.seats);
  document.getElementById('fp-open').textContent=all.filter(s=>!s.closed&&!s.taken&&!s.pending).length;
  document.getElementById('fp-taken').textContent=all.filter(s=>s.taken&&!s.pending).length;
  document.getElementById('fp-pend').textContent=all.filter(s=>s.pending).length;
  document.getElementById('fp-closed').textContent=all.filter(s=>s.closed).length;
}

// ══════════════════════════════════════════════════
// RENDER LISTS
// ══════════════════════════════════════════════════
function renderHistory() {
  const el=document.getElementById('history-list');
  el.innerHTML=S.bookings.length?S.bookings.map(b=>`
    <div class="bk-item">
      <div style="flex:1">
        <div style="display:flex;align-items:center;gap:7px;margin-bottom:3px;flex-wrap:wrap">
          <span class="bk-id">${b.id}</span>
          <span class="pill ${b.status}">${b.status==='confirmed'?'✅ ยืนยัน':b.status==='pending'?'⏳ รออนุมัติ':'❌ ยกเลิก'}</span>
          <span style="font-size:.63rem;color:${b.mode==='paid'?'var(--info)':'var(--success)'};background:${b.mode==='paid'?'rgba(74,144,217,.12)':'rgba(76,175,130,.1)'};padding:2px 5px;border-radius:4px">${b.mode==='paid'?'💳':'🆓'}</span>
        </div>
        <div style="font-weight:600;font-size:.88rem">${b.seats.join(', ')}</div>
        <div style="font-size:.72rem;color:var(--muted);margin-top:2px">${b.dateLabel||b.date} · ${b.time} · ${b.persons} คน${b.note?' · '+b.note:''}</div>
      </div>
      <div style="display:flex;flex-direction:column;gap:5px;align-items:flex-end">
        ${b.slip?`<button class="btn btn-s btn-sm" onclick="viewSlipSrc('${b.id}')">🧾 สลิป</button>`:''}
        ${b.status!=='cancelled'?`<button class="btn btn-d btn-sm" onclick="cancelBookingById('${b.id}')">ยกเลิก</button>`:''}
      </div>
    </div>`).join(''):'<div style="text-align:center;color:var(--muted);padding:28px;font-size:.85rem">ยังไม่มีประวัติการจอง</div>';
  document.getElementById('p-total-bk').textContent=S.bookings.length;
  document.getElementById('p-conf-bk').textContent=S.bookings.filter(b=>b.status==='confirmed').length;
  const ph=S.bookings.filter(b=>b.status==='pending').length;
  const bh=document.getElementById('badge-hist');
  if(bh){bh.textContent=ph;bh.style.display=ph?'':'none';}
  const bhd=document.getElementById('bn-hist-dot');
  if(bhd) bhd.style.display=ph?'':'none';
}
function renderAllBk() {
  const search=(document.getElementById('bk-search')?.value||'').toLowerCase();
  const filter=document.getElementById('bk-filter')?.value||'';
  const ownerDate=document.getElementById('owner-date-hidden')?.value||'';
  const list=S.bookings.filter(b=>{
    if(filter&&b.status!==filter) return false;
    if(search&&!b.id.toLowerCase().includes(search)&&!b.customer.toLowerCase().includes(search)&&!(b.phone||'').includes(search)) return false;
    if(ownerDate&&b.date!==ownerDate) return false;
    return true;
  });
  document.getElementById('all-bk-table').innerHTML=list.length?list.map(b=>`
    <tr>
      <td><span class="bk-id">${b.id}</span></td>
      <td style="font-weight:600">${b.customer}</td>
      <td style="font-size:.77rem">${b.phone||'-'}</td>
      <td style="font-size:.77rem">${b.dateLabel||b.date}<br>${b.time}</td>
      <td style="font-size:.72rem">${b.seats.join(', ')}</td>
      <td style="text-align:center">${b.persons}</td>
      <td><span class="pill ${b.status}">${b.status==='confirmed'?'✅ ยืนยัน':b.status==='pending'?'⏳ รออนุมัติ':'❌ ยกเลิก'}</span></td>
      <td>${b.slip?`<button class="btn btn-s btn-sm" onclick="viewSlipSrc('${b.id}')">🧾</button>`:'-'}</td>
      <td style="white-space:nowrap">
        ${b.status==='pending'?`<button class="btn btn-g btn-sm" style="margin-right:4px" onclick="openApprove('${b.id}')">✅</button>`:''}
        ${b.status!=='cancelled'?`<button class="btn btn-d btn-sm" onclick="cancelBookingById('${b.id}')">ยกเลิก</button>`:''}
      </td>
    </tr>`).join(''):'<tr><td colspan="9" style="text-align:center;color:var(--muted);padding:22px">ไม่มีรายการ</td></tr>';
  updateBadges();
}
function viewSlipSrc(idOrSrc) {
  let src=idOrSrc;
  if(!idOrSrc.startsWith('data:')){const b=S.bookings.find(x=>x.id===idOrSrc);if(!b?.slip)return;src=b.slip;}
  document.getElementById('slip-view-img').src=src; openModal('modal-slip');
}
function renderMembers() {
  document.getElementById('member-table').innerHTML=`
    <tr>
      <td style="font-weight:600">${document.getElementById('p-fname')?.value||''} ${document.getElementById('p-lname')?.value||''}</td>
      <td>${document.getElementById('p-phone')?.value||''}</td>
      <td style="color:var(--muted)">${document.getElementById('p-email')?.value||''}</td>
      <td style="text-align:center;color:var(--gold2)">${S.bookings.length}</td>
      <td><span class="pill confirmed">✅ ใช้งาน</span></td>
    </tr>`;
}

// ══════════════════════════════════════════════════
// DASHBOARD
// ══════════════════════════════════════════════════
function updateHomeStats() {
  const all=Object.values(S.seats);
  document.getElementById('st-total').textContent=all.length;
  document.getElementById('st-avail').textContent=all.filter(s=>!s.closed&&!s.taken&&!s.pending).length;
  document.getElementById('st-today').textContent=S.bookings.filter(b=>b.status!=='cancelled').length;
  document.getElementById('st-mode').textContent=S.bookingMode==='paid'?'💰 จ่ายเงิน':'🆓 ฟรี';
  document.getElementById('st-mode-sub').textContent=S.bookingMode==='paid'?'โอนเงิน + สลิป':'ไม่มีค่าใช้จ่าย';
  const rec=document.getElementById('recent-bk'); if(!rec) return;
  const recent=S.bookings.slice(0,5);
  rec.innerHTML=recent.length?recent.map(b=>`
    <div style="display:flex;align-items:center;gap:10px;padding:7px 0;border-bottom:1px solid var(--border)">
      <span class="bk-id">${b.id}</span>
      <span style="flex:1;font-size:.82rem">${b.customer}</span>
      <span class="pill ${b.status}" style="font-size:.63rem">${b.status==='confirmed'?'✅':b.status==='pending'?'⏳':'❌'}</span>
    </div>`).join(''):'<div style="color:var(--muted);font-size:.82rem;padding:10px 0">ยังไม่มีการจอง</div>';
}
function updateBadges() {
  const pend=S.bookings.filter(b=>b.status==='pending').length;
  const pb=document.getElementById('badge-pending'); if(pb){pb.textContent=pend;pb.style.display=pend?'':'none';}
  const pc=document.getElementById('pending-count'); if(pc) pc.textContent=pend;
  const bpd=document.getElementById('bn-pend-dot'); if(bpd) bpd.style.display=pend?'':'none';
}

// ══════════════════════════════════════════════════
// PROMO SLIDER
// ══════════════════════════════════════════════════
const DEFAULT_PROMOS=[
  {id:1,title:'SUNSHINE CONCERT 2025',subtitle:'15 กันยายน 2568 · Thunder Dome',color:'linear-gradient(135deg,#1a0533,#3a0966)',img:null},
  {id:2,title:'KNOCK OUT ZONE NEW!',subtitle:'โซนใหม่เปิดแล้ว · จำนวนจำกัด',color:'linear-gradient(135deg,#1a0000,#4a0000)',img:null},
  {id:3,title:'EARLY BIRD',subtitle:'จองล่วงหน้า รับส่วนลดพิเศษ',color:'linear-gradient(135deg,#001a0a,#004a20)',img:null},
];
function renderPromoSlider() {
  const track=document.getElementById('promo-track');
  const dots=document.getElementById('promo-dots');
  if(!track) return;
  const promos=S.promos.length?S.promos:DEFAULT_PROMOS;
  track.innerHTML=promos.map(p=>`
    <div class="promo-slide">
      ${p.img?`<img src="${p.img}" alt="${p.title}" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0">`:`<div class="promo-bg" style="background:${p.color}"><div style="position:absolute;inset:0;background:radial-gradient(ellipse at 30% 50%,rgba(201,151,58,.15),transparent 60%)"></div></div>`}
      <div class="promo-txt"><h3>${p.title}</h3><p>${p.subtitle}</p></div>
    </div>`).join('');
  dots.innerHTML=promos.map((_,i)=>`<button class="promo-dot${i===S.promoIdx?' active':''}" onclick="promoGo(${i})"></button>`).join('');
  promoGo(S.promoIdx,false);
}
function promoGo(idx,animate=true) {
  const promos=S.promos.length?S.promos:DEFAULT_PROMOS;
  S.promoIdx=(idx+promos.length)%promos.length;
  const track=document.getElementById('promo-track'); if(!track) return;
  track.style.transition=animate?'transform .5s cubic-bezier(.4,0,.2,1)':'none';
  track.style.transform=`translateX(-${S.promoIdx*100}%)`;
  document.querySelectorAll('.promo-dot').forEach((d,i)=>d.classList.toggle('active',i===S.promoIdx));
}
function promoMove(dir){promoGo(S.promoIdx+dir);resetPromoTimer();}
function resetPromoTimer(){clearInterval(S.promoTimer);S.promoTimer=setInterval(()=>promoMove(1),4000);}
function renderPromoEdit() {
  const el=document.getElementById('promo-edit-list'); if(!el) return;
  const promos=S.promos.length?S.promos:DEFAULT_PROMOS;
  el.innerHTML=promos.map((p,i)=>`
    <div class="promo-edit-item">
      ${p.img?`<img class="promo-thumb" src="${p.img}">`:`<div class="promo-thumb-ph" style="background:${p.color}">🖼</div>`}
      <div style="flex:1;min-width:0">
        <input class="fi" style="margin-bottom:5px;font-size:.79rem" value="${p.title}" oninput="if(S.promos[${i}])S.promos[${i}].title=this.value;renderPromoSlider()">
        <input class="fi" style="font-size:.74rem" value="${p.subtitle}" oninput="if(S.promos[${i}])S.promos[${i}].subtitle=this.value;renderPromoSlider()">
      </div>
      <div style="display:flex;flex-direction:column;gap:5px">
        <button class="btn btn-s btn-sm" onclick="document.getElementById('promo-img-${i}').click()">🖼 เปลี่ยน</button>
        <input type="file" id="promo-img-${i}" accept="image/*" style="display:none" onchange="changePromoImg(${i},this)">
        <button class="btn btn-d btn-sm" onclick="deletePromo(${i})">🗑</button>
      </div>
    </div>`).join('');
}
function addPromoImage(input) {
  if(!input.files[0]) return;
  const reader=new FileReader();
  reader.onload=async e=>{
    const np={title:'โปรโมชัน',subtitle:'รายละเอียด',color:'linear-gradient(135deg,#0a0a1a,#1a1a3a)',img:e.target.result};
    if(!S.promos.length) S.promos=[...DEFAULT_PROMOS];
    try{const r=await api('save_promo',np);np.id=r.id;}catch(e2){np.id=Date.now();}
    S.promos.push(np); renderPromoSlider(); renderPromoEdit(); toast('เพิ่มภาพโปรโมชันแล้ว ✓','ok');
  };
  reader.readAsDataURL(input.files[0]);
}
function changePromoImg(idx,input) {
  if(!input.files[0]) return;
  const reader=new FileReader();
  reader.onload=e=>{
    if(!S.promos.length) S.promos=[...DEFAULT_PROMOS];
    if(S.promos[idx]) S.promos[idx].img=e.target.result;
    renderPromoSlider(); renderPromoEdit();
    if(S.promos[idx]?.id) api('save_promo',S.promos[idx]).catch(()=>{});
    toast('เปลี่ยนภาพแล้ว ✓','ok');
  };
  reader.readAsDataURL(input.files[0]);
}
async function deletePromo(idx) {
  if(!S.promos.length) S.promos=[...DEFAULT_PROMOS];
  const p=S.promos[idx]; S.promos.splice(idx,1);
  if(S.promoIdx>=S.promos.length) S.promoIdx=0;
  renderPromoSlider(); renderPromoEdit();
  if(p?.id) api('delete_promo',{id:p.id}).catch(()=>{});
  toast('ลบโปรโมชันแล้ว');
}

// ══════════════════════════════════════════════════
// SETTINGS & QR
// ══════════════════════════════════════════════════
function previewMode() {
  document.getElementById('paid-config').style.display=document.getElementById('mode-select').value==='paid'?'':'none';
}
async function applyMode() {
  S.bookingMode=document.getElementById('mode-select').value;
  S.account.name=document.getElementById('acct-name')?.value||S.account.name;
  S.account.number=document.getElementById('acct-number')?.value||S.account.number;
  S.account.bank=document.getElementById('acct-bank')?.value||S.account.bank;
  const lbl2=document.getElementById('curr-mode-lbl');
  if(lbl2) lbl2.textContent=S.bookingMode==='paid'?'💰 ชำระเงิน':'🆓 จองฟรี';
  const banner=document.getElementById('booking-mode-banner');
  if(banner){
    banner.className='mode-badge '+(S.bookingMode==='paid'?'mode-paid':'mode-free');
    banner.textContent=S.bookingMode==='paid'?'💳 โหมดชำระเงิน':'🆓 โหมดจองฟรี';
  }
  updateHomeStats();
  try {
    await api('save_settings',{shopName:document.getElementById('shop-name')?.value||'SUNSHINE',acctName:S.account.name,acctNumber:S.account.number,acctBank:S.account.bank,bookingMode:S.bookingMode});
    toast('บันทึกการตั้งค่าแล้ว ✓','ok');
  } catch(e){toast('❌ บันทึกล้มเหลว','warn');}
}
function refreshQR() {
  const num=document.getElementById('acct-number')?.value||'';
  const name=document.getElementById('acct-name')?.value||'';
  const bank=document.getElementById('acct-bank')?.value||'';
  document.getElementById('qr-acct-lbl').textContent=name;
  document.getElementById('qr-bank-lbl').textContent=bank+' · '+num;
  drawQR('qr-canvas',num+name);
}
function drawQR(canvasId,text) {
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

// ══════════════════════════════════════════════════
// CALENDARS
// ══════════════════════════════════════════════════
const CAL={year:0,month:0,today:null};
const FP_CAL={year:0,month:0,today:null};
const OWNER_CAL={year:0,month:0,today:null};

function openCalModal(){
  const t=new Date();t.setHours(0,0,0,0);
  CAL.year=t.getFullYear();CAL.month=t.getMonth();CAL.today=t;
  renderCal(); openModal('modal-cal');
}
function calNav(dir){CAL.month+=dir;if(CAL.month>11){CAL.month=0;CAL.year++;}if(CAL.month<0){CAL.month=11;CAL.year--;}renderCal();}
function renderCal(){
  const today=CAL.today;
  const maxDate=new Date(today);maxDate.setDate(today.getDate()+90);
  document.getElementById('cal-month-label').textContent=THAI_MONTHS[CAL.month]+' '+(CAL.year+543);
  const grid=document.getElementById('cal-grid'); grid.innerHTML='';
  const firstDay=new Date(CAL.year,CAL.month,1).getDay();
  const offset=(firstDay+6)%7;
  const daysInMonth=new Date(CAL.year,CAL.month+1,0).getDate();
  for(let i=0;i<offset;i++){const e=document.createElement('div');e.style.height='36px';grid.appendChild(e);}
  for(let d=1;d<=daysInMonth;d++){
    const thisDate=new Date(CAL.year,CAL.month,d);
    const iso=`${CAL.year}-${String(CAL.month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const inRange=thisDate>=today&&thisDate<=maxDate;
    const isSelected=document.getElementById('b-date').value===iso;
    const isToday=thisDate.getTime()===today.getTime();
    const btn=document.createElement('div');
    btn.textContent=d;
    btn.style.cssText=`height:36px;display:flex;align-items:center;justify-content:center;border-radius:50%;font-size:.87rem;font-weight:${isToday||isSelected?'700':'400'};cursor:${inRange?'pointer':'default'};color:${!inRange?'#555':'var(--text)'};background:${isSelected?'#1a73e8':isToday&&!isSelected?'rgba(26,115,232,.18)':'transparent'};transition:background .15s;`;
    if(inRange){
      btn.onmouseover=()=>{if(!isSelected)btn.style.background='rgba(26,115,232,.15)';};
      btn.onmouseout=()=>{if(!isSelected)btn.style.background='transparent';};
      btn.onclick=()=>selectCalDate(CAL.year,CAL.month,d);
    }
    grid.appendChild(btn);
  }
}
function selectCalDate(y,m,d){
  const iso=`${y}-${String(m+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
  const dow=THAI_DOW[new Date(y,m,d).getDay()];
  const label=`วัน${dow}ที่ ${d} ${THAI_MONTHS[m]} ${y+543}`;
  document.getElementById('b-date').value=iso;
  document.getElementById('b-date-label').textContent=label;
  document.getElementById('b-date-display').style.borderColor='var(--gold)';
  switchDate(iso); closeModal('modal-cal');
}

function openFPCalModal(){
  const t=new Date();t.setHours(0,0,0,0);
  FP_CAL.year=t.getFullYear();FP_CAL.month=t.getMonth();FP_CAL.today=t;
  renderFPCal(); openModal('modal-fp-cal');
}
function fpCalNav(dir){FP_CAL.month+=dir;if(FP_CAL.month>11){FP_CAL.month=0;FP_CAL.year++;}if(FP_CAL.month<0){FP_CAL.month=11;FP_CAL.year--;}renderFPCal();}
function renderFPCal(){
  document.getElementById('fp-cal-month-label').textContent=THAI_MONTHS[FP_CAL.month]+' '+(FP_CAL.year+543);
  const grid=document.getElementById('fp-cal-grid'); grid.innerHTML='';
  const firstDay=new Date(FP_CAL.year,FP_CAL.month,1).getDay();
  const offset=(firstDay+6)%7;
  const daysInMonth=new Date(FP_CAL.year,FP_CAL.month+1,0).getDate();
  const currentSel=S.selectedDate;
  for(let i=0;i<offset;i++){const e=document.createElement('div');e.style.height='36px';grid.appendChild(e);}
  for(let d=1;d<=daysInMonth;d++){
    const iso=`${FP_CAL.year}-${String(FP_CAL.month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const isToday=new Date(FP_CAL.year,FP_CAL.month,d).getTime()===FP_CAL.today.getTime();
    const isSelected=currentSel===iso;
    const cnt=S.bookings.filter(b=>b.date===iso&&b.status!=='cancelled').length;
    const btn=document.createElement('div');
    btn.style.cssText=`height:40px;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:8px;font-size:.84rem;font-weight:${isToday||isSelected?'700':'400'};cursor:pointer;background:${isSelected?'#1a73e8':isToday?'rgba(26,115,232,.18)':'transparent'};transition:background .15s;`;
    btn.innerHTML=`<span style="color:${isSelected?'#fff':'var(--text)'}">${d}</span>${cnt?`<span style="font-size:.5rem;color:${isSelected?'#fff':'var(--gold2)'};font-weight:700">${cnt}จอง</span>`:''}`;
    btn.onmouseover=()=>{if(!isSelected)btn.style.background='rgba(26,115,232,.15)';};
    btn.onmouseout=()=>{if(!isSelected)btn.style.background=isToday?'rgba(26,115,232,.18)':'transparent';};
    btn.onclick=()=>selectFPDate(FP_CAL.year,FP_CAL.month,d,iso);
    grid.appendChild(btn);
  }
}
function selectFPDate(y,m,d,iso){
  const dow=THAI_DOW[new Date(y,m,d).getDay()];
  const label=`วัน${dow}ที่ ${d} ${THAI_MONTHS[m]} ${y+543}`;
  document.getElementById('fp-date-label').textContent=label;
  document.getElementById('b-date').value=iso;
  document.getElementById('b-date-label').textContent=label;
  document.getElementById('b-date-display').style.borderColor='var(--gold)';
  switchDate(iso); closeModal('modal-fp-cal');
}

function openOwnerCalModal(){
  const t=new Date();t.setHours(0,0,0,0);
  OWNER_CAL.year=t.getFullYear();OWNER_CAL.month=t.getMonth();OWNER_CAL.today=t;
  renderOwnerCal(); openModal('modal-owner-cal');
}
function ownerCalNav(dir){OWNER_CAL.month+=dir;if(OWNER_CAL.month>11){OWNER_CAL.month=0;OWNER_CAL.year++;}if(OWNER_CAL.month<0){OWNER_CAL.month=11;OWNER_CAL.year--;}renderOwnerCal();}
function renderOwnerCal(){
  document.getElementById('owner-cal-month-label').textContent=THAI_MONTHS[OWNER_CAL.month]+' '+(OWNER_CAL.year+543);
  const grid=document.getElementById('owner-cal-grid'); grid.innerHTML='';
  const firstDay=new Date(OWNER_CAL.year,OWNER_CAL.month,1).getDay();
  const offset=(firstDay+6)%7;
  const daysInMonth=new Date(OWNER_CAL.year,OWNER_CAL.month+1,0).getDate();
  const currentSel=document.getElementById('owner-date-hidden')?.value||'';
  for(let i=0;i<offset;i++){const e=document.createElement('div');e.style.height='36px';grid.appendChild(e);}
  for(let d=1;d<=daysInMonth;d++){
    const iso=`${OWNER_CAL.year}-${String(OWNER_CAL.month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const isToday=new Date(OWNER_CAL.year,OWNER_CAL.month,d).getTime()===OWNER_CAL.today.getTime();
    const isSelected=currentSel===iso;
    const cnt=S.bookings.filter(b=>b.date===iso&&b.status!=='cancelled').length;
    const btn=document.createElement('div');
    btn.style.cssText=`height:36px;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:8px;font-size:.82rem;font-weight:${isToday||isSelected?'700':'400'};cursor:pointer;background:${isSelected?'#1a73e8':isToday?'rgba(26,115,232,.18)':'transparent'};transition:background .15s;`;
    btn.innerHTML=`<span style="color:${isSelected?'#fff':'var(--text)'}">${d}</span>${cnt?`<span style="font-size:.5rem;color:${isSelected?'#fff':'var(--gold2)'};font-weight:700">${cnt}จอง</span>`:''}`;
    btn.onmouseover=()=>{if(!isSelected)btn.style.background='rgba(26,115,232,.15)';};
    btn.onmouseout=()=>{if(!isSelected)btn.style.background=isToday?'rgba(26,115,232,.18)':'transparent';};
    btn.onclick=()=>selectOwnerDate(OWNER_CAL.year,OWNER_CAL.month,d,iso);
    grid.appendChild(btn);
  }
}
function selectOwnerDate(y,m,d,iso){
  const dow=THAI_DOW[new Date(y,m,d).getDay()];
  document.getElementById('owner-date-hidden').value=iso;
  document.getElementById('owner-date-label').textContent=`วัน${dow}ที่ ${d} ${THAI_MONTHS[m]} ${y+543}`;
  document.getElementById('owner-date-display').style.borderColor='var(--gold)';
  closeModal('modal-owner-cal'); renderAllBk();
}
function clearOwnerDateFilter(){
  document.getElementById('owner-date-hidden').value='';
  document.getElementById('owner-date-label').textContent='ทุกวัน';
  document.getElementById('owner-date-display').style.borderColor='var(--border2)';
  renderAllBk();
}

// ══════════════════════════════════════════════════
// MAP TOGGLE / UTILS
// ══════════════════════════════════════════════════
function toggleMapCard(){
  const body=document.getElementById('map-collapsible');
  const btn=document.getElementById('map-toggle-btn');
  const isOpen=!body.classList.contains('collapsed');
  if(isOpen){body.classList.add('collapsed');btn.textContent='▼ แสดง';btn.style.color='var(--muted)';}
  else{body.classList.remove('collapsed');btn.textContent='▲ ซ่อน';btn.style.color='var(--gold2)';}
}
function initDragScroll(id){
  const el=document.getElementById(id); if(!el) return;
  let down=false,sx,sl;
  el.addEventListener('mousedown',e=>{if(e.target.dataset?.sid)return;down=true;sx=e.pageX-el.offsetLeft;sl=el.scrollLeft;el.style.cursor='grabbing';});
  ['mouseleave','mouseup'].forEach(ev=>el.addEventListener(ev,()=>{down=false;el.style.cursor='grab';}));
  el.addEventListener('mousemove',e=>{if(!down)return;e.preventDefault();el.scrollLeft=sl-(e.pageX-el.offsetLeft-sx);});
}

// ══════════════════════════════════════════════════
// NAV
// ══════════════════════════════════════════════════
function goPage(name,el){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.si').forEach(s=>s.classList.remove('active'));
  document.getElementById('page-'+name)?.classList.add('active');
  if(el) el.classList.add('active');
  _onPageShow(name);
}
function goPageMobile(name,el,role){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.getElementById('page-'+name)?.classList.add('active');
  document.querySelectorAll('#bn-'+role+' .bn-item').forEach(b=>b.classList.remove('active'));
  if(el) el.classList.add('active');
  _onPageShow(name);
}
function _onPageShow(name){
  if(name==='home'){updateHomeStats();renderPromoSlider();resetPromoTimer();}
  if(name==='booking') updateSeatStats();
  if(name==='history') renderHistory();
  if(name==='profile'){renderHistory();}
  if(name==='floorplan') updateFPStats();
  if(name==='all-bookings') renderAllBk();
  if(name==='members') renderMembers();
  if(name==='settings'){renderPromoEdit();}
}
function switchRole(role){
  S.role=role;
  document.getElementById('btn-role-customer').classList.toggle('active', role==='customer');
  document.getElementById('btn-role-owner').classList.toggle('active', role==='owner');
  document.getElementById('btn-role-owner').textContent = role==='owner' ? '🚪 ออกจากระบบ' : '🏪 เจ้าของ';
  document.getElementById('btn-role-owner').onclick = role==='owner' ? logoutOwner : openLoginModal;
  document.getElementById('menuCustomer').style.display=role==='customer'?'':'none';
  document.getElementById('menuOwner').style.display=role==='owner'?'':'none';
  document.getElementById('bn-customer').style.display=role==='customer'?'':'none';
  document.getElementById('bn-owner').style.display=role==='owner'?'':'none';
  document.getElementById('uInitial').textContent=role==='customer'?
    (document.getElementById('p-fname')?.value||'ส')[0]:'ร';
  const firstSiC=document.querySelector(role==='customer'?'#menuCustomer .si':'#menuOwner .si');
  const firstBn=document.querySelector('#bn-'+role+' .bn-item');
  document.querySelectorAll('.si').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.bn-item').forEach(b=>b.classList.remove('active'));
  if(firstSiC) firstSiC.classList.add('active');
  if(firstBn) firstBn.classList.add('active');
  goPage('home',firstSiC);
}

function openLoginModal(){
  document.getElementById('login-id').value='';
  document.getElementById('login-pass').value='';
  document.getElementById('login-error').style.display='none';
  openModal('modal-login');
  setTimeout(()=>document.getElementById('login-id').focus(),100);
}
function closeLoginModal(){
  closeModal('modal-login');
}
function toggleLoginPass(){
  const inp=document.getElementById('login-pass');
  inp.type=inp.type==='password'?'text':'password';
}
function doLogin(){
  const id=document.getElementById('login-id').value.trim();
  const pass=document.getElementById('login-pass').value;
  if(id==='admin888' && pass==='admin888'){
    closeModal('modal-login');
    switchRole('owner');
    toast('ยินดีต้อนรับ เจ้าของร้าน ✓','ok');
  } else {
    document.getElementById('login-error').style.display='';
    document.getElementById('login-pass').value='';
    document.getElementById('login-pass').focus();
  }
}
function logoutOwner(){
  switchRole('customer');
  toast('ออกจากระบบแล้ว');
}
function saveProfile(){
  const fn=document.getElementById('p-fname').value;
  const ln=document.getElementById('p-lname').value;
  document.getElementById('p-display').textContent=fn+' '+ln;
  document.getElementById('uInitial').textContent=(fn[0]||'ส');
  toast('บันทึกแล้ว ✓','ok');
}

// ══════════════════════════════════════════════════
// MODAL / TOAST
// ══════════════════════════════════════════════════
function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
window.onclick=e=>{
  ['modal-book','modal-slip','modal-approve','modal-zone','modal-seat-action','modal-cal','modal-fp-cal','modal-owner-cal','modal-cust-auth','modal-cust-profile'].forEach(id=>{
    if(e.target===document.getElementById(id)) closeModal(id);
  });
};
function toast(msg,type=''){
  const el=document.getElementById('toast');
  el.textContent=msg; el.className='show'+(type?' '+type:'');
  clearTimeout(el._t); el._t=setTimeout(()=>el.className='',3200);
}

// ══════════════════════════════════════════════════
// DATA LOADING
// ══════════════════════════════════════════════════
async function loadDateData(dateISO){
  try{
    const[bRes,scRes]=await Promise.all([
      fetch(API_URL+'?action=get_bookings&date='+dateISO).then(r=>r.json()).catch(()=>({bookings:[]})),
      fetch(API_URL+'?action=get_seat_closed&date='+dateISO).then(r=>r.json()).catch(()=>({closedSeats:{}}))
    ]);
    if(bRes.bookings){
      bRes.bookings.forEach(b=>{
        if(!S.bookings.find(x=>x.id===b.id)){
          S.bookings.unshift({id:b.id,customer:b.customer,phone:b.phone,date:b.book_date,dateLabel:b.date_label,time:b.book_time,persons:b.persons,note:b.note||'',seats:b.seats,status:b.status,mode:b.mode,slip:b.slip||null});
        } else {
          // update status jika berubah
          const existing=S.bookings.find(x=>x.id===b.id);
          if(existing) existing.status=b.status;
        }
      });
    }
    if(scRes.closedSeats){
      const dc=closedByDate[dateISO]||{};
      Object.entries(scRes.closedSeats).forEach(([sid,val])=>{dc[sid]=val;});
      closedByDate[dateISO]=dc;
    }
  }catch(e){console.warn('loadDateData:',e);}
}

// ══════════════════════════════════════════════════
// INIT
// ══════════════════════════════════════════════════
async function init(){
  // Today label
  const td=new Date();
  const dow=THAI_DOW[td.getDay()];
  const todayISO=td.toISOString().split('T')[0];
  const todayLabel=`วัน${['อา','จ','อ','พ','พฤ','ศ','ส'][td.getDay()]}ที่ ${td.getDate()} ${THAI_MONTHS[td.getMonth()]} ${td.getFullYear()+543}`;
  document.getElementById('today-label').textContent=todayLabel;
  document.getElementById('b-date').value=todayISO;
  document.getElementById('b-date-label').textContent=todayLabel;
  document.getElementById('b-date-display').style.borderColor='var(--gold)';
  document.getElementById('fp-date-label').textContent=todayLabel;
  S.selectedDate=todayISO;

  // Build seats
  buildAllSeats();

  // Build maps immediately (before DB)
  const ci=document.getElementById('cust-map-inner');
  ci.innerHTML=''; ci.appendChild(buildMapHTML('customer')); populateMap('customer');
  const oi=document.getElementById('owner-map-inner');
  oi.innerHTML=''; oi.appendChild(buildMapHTML('owner')); populateMap('owner');

  updateHomeStats(); updateSeatStats(); updateFPStats();
  renderPromoSlider(); renderPromoEdit(); resetPromoTimer();
  initDragScroll('cust-map-scroll'); initDragScroll('owner-map-scroll');
  drawQR('qr-canvas',S.account.number+S.account.name);

  // Load from DB
  try{
    // Settings
    const sRes=await api('get_settings');
    if(sRes.settings){
      const st=sRes.settings;
      S.bookingMode=st.booking_mode||'free';
      S.account.name=st.acct_name||'';
      S.account.number=st.acct_number||'';
      S.account.bank=st.acct_bank||'กสิกรไทย (KBANK)';
      const shopNameEl=document.getElementById('shop-name');
      if(shopNameEl) shopNameEl.value=st.shop_name||'SUNSHINE CONCERT';
      document.getElementById('shop-name-display').textContent=st.shop_name||'ระบบจองที่นั่ง';
      const acctNameEl=document.getElementById('acct-name');
      const acctNumEl=document.getElementById('acct-number');
      const acctBankEl=document.getElementById('acct-bank');
      if(acctNameEl) acctNameEl.value=S.account.name;
      if(acctNumEl) acctNumEl.value=S.account.number;
      if(acctBankEl) acctBankEl.value=S.account.bank;
      const ms=document.getElementById('mode-select');
      if(ms){ms.value=S.bookingMode;previewMode();}
      const lbl3=document.getElementById('curr-mode-lbl');
      if(lbl3) lbl3.textContent=S.bookingMode==='paid'?'💰 ชำระเงิน':'🆓 จองฟรี';
      const banner=document.getElementById('booking-mode-banner');
      if(banner){
        banner.className='mode-badge '+(S.bookingMode==='paid'?'mode-paid':'mode-free');
        banner.textContent=S.bookingMode==='paid'?'💳 โหมดชำระเงิน':'🆓 โหมดจองฟรี';
      }
      refreshQR();
    }
    // Promos
    const pRes=await api('get_promos');
    if(pRes.promos?.length){S.promos=pRes.promos;renderPromoSlider();renderPromoEdit();}
    // Bookings + seat_closed today
    await loadDateData(todayISO);
    applyDateSeats(todayISO);
    rebuildCustomerMap(); rebuildOwnerMap();
    updateHomeStats(); updateSeatStats(); updateFPStats(); updateBadges();
  }catch(e){
    console.warn('โหลดข้อมูลจาก DB ล้มเหลว — ระบบทำงานได้ปกติแต่ไม่มีข้อมูล:',e.message);
  }
}

// ══════════════════════════════════════════════════
// CUSTOMER AUTH  (localStorage-based)
// ══════════════════════════════════════════════════
const CUST_DB_KEY = 'ko_cust_db_v1';   // all registered customers
const CUST_SES_KEY = 'ko_cust_ses_v1'; // current session phone

function getCustDB() {
  try { return JSON.parse(localStorage.getItem(CUST_DB_KEY) || '{}'); } catch(e) { return {}; }
}
function saveCustDB(db) {
  localStorage.setItem(CUST_DB_KEY, JSON.stringify(db));
}
function getCustSession() {
  return localStorage.getItem(CUST_SES_KEY) || null;
}
function setCustSession(phone) {
  if (phone) localStorage.setItem(CUST_SES_KEY, phone);
  else localStorage.removeItem(CUST_SES_KEY);
}
function getCurrentCust() {
  const phone = getCustSession();
  if (!phone) return null;
  const db = getCustDB();
  return db[phone] || null;
}

// ─── Prompt login when guest clicks a seat ──────────
function promptLoginFromSeat() {
  // Show & shake the nudge bar above login gate
  const nudge = document.getElementById('map-login-nudge');
  if (nudge) {
    nudge.style.display = '';
    const inner = nudge.querySelector('div');
    if (inner) {
      inner.classList.remove('nudge-shake');
      void inner.offsetWidth; // trigger reflow
      inner.classList.add('nudge-shake');
    }
  }
  toast('🔑 กรุณาเข้าสู่ระบบก่อนเลือกที่นั่ง','warn');
  setTimeout(() => openCustAuthModal('login'), 420);
}

// ─── Open / close auth modal ────────────────────────
function openCustAuthModal(tab = 'login') {
  // clear fields
  ['cl-phone','cl-pass','cr-fname','cr-lname','cr-phone','cr-email','cr-pass','cr-pass2'].forEach(id => {
    const el = document.getElementById(id); if (el) el.value = '';
  });
  document.getElementById('cl-login-error').style.display = 'none';
  document.getElementById('cr-error').style.display = 'none';
  switchAuthTab(tab);
  openModal('modal-cust-auth');
  setTimeout(() => {
    const f = document.getElementById(tab === 'login' ? 'cl-phone' : 'cr-fname');
    if (f) f.focus();
  }, 120);
}

function switchAuthTab(tab) {
  document.getElementById('auth-tab-login').classList.toggle('active', tab === 'login');
  document.getElementById('auth-tab-register').classList.toggle('active', tab === 'register');
  document.getElementById('auth-panel-login').style.display = tab === 'login' ? '' : 'none';
  document.getElementById('auth-panel-register').style.display = tab === 'register' ? '' : 'none';
  document.getElementById('cust-auth-title').textContent = tab === 'login' ? '🔑 เข้าสู่ระบบ' : '📝 สมัครสมาชิก';
}

function togglePassVis(inputId, eyeId) {
  const inp = document.getElementById(inputId);
  inp.type = inp.type === 'password' ? 'text' : 'password';
}

// ─── Login ──────────────────────────────────────────
function doCustLogin() {
  const phone = document.getElementById('cl-phone').value.trim();
  const pass  = document.getElementById('cl-pass').value;
  const errEl = document.getElementById('cl-login-error');
  errEl.style.display = 'none';
  if (!phone || !pass) { errEl.textContent = '❌ กรุณากรอกเบอร์โทรและรหัสผ่าน'; errEl.style.display = ''; return; }
  const db = getCustDB();
  const cust = db[phone];
  if (!cust || cust.pass !== btoa(pass)) {
    errEl.textContent = '❌ เบอร์โทรหรือรหัสผ่านไม่ถูกต้อง';
    errEl.style.display = '';
    document.getElementById('cl-pass').value = '';
    return;
  }
  setCustSession(phone);
  closeModal('modal-cust-auth');
  onCustLogin(cust);
  toast(`ยินดีต้อนรับ ${cust.fname} ✓`, 'ok');
}

// ─── Register ───────────────────────────────────────
function doCustRegister() {
  const fname  = document.getElementById('cr-fname').value.trim();
  const lname  = document.getElementById('cr-lname').value.trim();
  const phone  = document.getElementById('cr-phone').value.trim();
  const email  = document.getElementById('cr-email').value.trim();
  const pass   = document.getElementById('cr-pass').value;
  const pass2  = document.getElementById('cr-pass2').value;
  const errEl  = document.getElementById('cr-error');
  errEl.style.display = 'none';

  if (!fname)  { showCrErr('❌ กรุณากรอกชื่อ'); return; }
  if (!phone || !/^0[689]\d{8}$/.test(phone)) { showCrErr('❌ เบอร์โทรไม่ถูกต้อง (10 หลัก เริ่มด้วย 06/08/09)'); return; }
  if (!pass || pass.length < 6) { showCrErr('❌ รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร'); return; }
  if (pass !== pass2) { showCrErr('❌ รหัสผ่านไม่ตรงกัน'); return; }

  const db = getCustDB();
  if (db[phone]) { showCrErr('❌ เบอร์โทรนี้มีบัญชีอยู่แล้ว'); return; }

  const cust = { fname, lname, phone, email, pass: btoa(pass), createdAt: new Date().toISOString() };
  db[phone] = cust;
  saveCustDB(db);
  setCustSession(phone);
  closeModal('modal-cust-auth');
  onCustLogin(cust);
  toast(`สมัครสมาชิกสำเร็จ ยินดีต้อนรับ ${fname} ✓`, 'ok');
}
function showCrErr(msg) {
  const el = document.getElementById('cr-error');
  el.textContent = msg; el.style.display = '';
}

// ─── Logout ─────────────────────────────────────────
function doCustLogout() {
  setCustSession(null);
  closeModal('modal-cust-profile');
  onCustLogout();
  toast('ออกจากระบบแล้ว');
}

// ─── Profile modal ──────────────────────────────────
function openCustProfileModal() {
  const cust = getCurrentCust(); if (!cust) return;
  document.getElementById('cp-fname').value  = cust.fname || '';
  document.getElementById('cp-lname').value  = cust.lname || '';
  document.getElementById('cp-phone').value  = cust.phone || '';
  document.getElementById('cp-email').value  = cust.email || '';
  const full = (cust.fname + ' ' + (cust.lname || '')).trim();
  document.getElementById('cp-displayname').textContent = full;
  document.getElementById('cp-phone-display').textContent = cust.phone;
  document.getElementById('cp-avatar').textContent = (cust.fname[0] || '?').toUpperCase();
  openModal('modal-cust-profile');
}
function saveCustProfile() {
  const cust = getCurrentCust(); if (!cust) return;
  const fname = document.getElementById('cp-fname').value.trim();
  const lname = document.getElementById('cp-lname').value.trim();
  const email = document.getElementById('cp-email').value.trim();
  if (!fname) { toast('กรุณากรอกชื่อ', 'warn'); return; }
  const db = getCustDB();
  db[cust.phone] = { ...cust, fname, lname, email };
  saveCustDB(db);
  setCustSession(cust.phone);
  closeModal('modal-cust-profile');
  refreshCustUI(db[cust.phone]);
  toast('บันทึกข้อมูลแล้ว ✓', 'ok');
}

// ─── UI state on login/logout ───────────────────────
function onCustLogin(cust) {
  refreshCustUI(cust);
  // ซ่อน gate + nudge, แสดงฟอร์ม
  const gate  = document.getElementById('booking-login-gate');
  const nudge = document.getElementById('map-login-nudge');
  const cont  = document.getElementById('booking-content');
  if (gate)  gate.style.display  = 'none';
  if (nudge) nudge.style.display = 'none';
  if (cont)  cont.style.display  = '';
  // Rebuild map เพื่อให้ seat event เปลี่ยนจาก guest-lock → toggleCart
  rebuildCustomerMap();
}
function onCustLogout() {
  // topbar
  document.getElementById('cust-topbar-badge').style.display = 'none';
  document.getElementById('cust-login-btn').style.display    = '';
  document.getElementById('uInitial').textContent = 'ส';
  // gate + nudge กลับมา, ซ่อนฟอร์ม
  const gate  = document.getElementById('booking-login-gate');
  const nudge = document.getElementById('map-login-nudge');
  const cont  = document.getElementById('booking-content');
  if (gate)  gate.style.display  = '';
  if (nudge) nudge.style.display = '';
  if (cont)  cont.style.display  = 'none';
  // clear cart + form
  S.cart.length = 0;
  document.getElementById('b-name').value  = '';
  document.getElementById('b-phone').value = '';
  // Rebuild map เพื่อให้ seat event กลับเป็น guest-lock
  rebuildCustomerMap();
  syncProfilePage();
}
function refreshCustUI(cust) {
  const full = (cust.fname + ' ' + (cust.lname || '')).trim();
  // topbar
  document.getElementById('cust-topbar-badge').style.display = '';
  document.getElementById('cust-login-btn').style.display    = 'none';
  document.getElementById('cust-topbar-name').textContent    = cust.fname;
  document.getElementById('uInitial').textContent            = (cust.fname[0] || 'ส').toUpperCase();
  // booking info bar
  document.getElementById('b-cust-bar-name').textContent  = full;
  document.getElementById('b-cust-bar-phone').textContent = cust.phone;
  // booking fields
  document.getElementById('b-name').value  = full;
  document.getElementById('b-phone').value = cust.phone;
  // profile page
  syncProfilePage(cust);
}
function syncProfilePage(cust) {
  cust = cust || getCurrentCust();
  if (!cust) return;
  const full = (cust.fname + ' ' + (cust.lname || '')).trim();
  const fn = document.getElementById('p-fname'); if (fn) fn.value = cust.fname;
  const ln = document.getElementById('p-lname'); if (ln) ln.value = cust.lname || '';
  const ph = document.getElementById('p-phone'); if (ph) ph.value = cust.phone;
  const em = document.getElementById('p-email'); if (em) em.value = cust.email || '';
  const pd = document.getElementById('p-display'); if (pd) pd.textContent = full;
  const ui = document.getElementById('uInitial'); if (ui && S.role === 'customer') ui.textContent = (cust.fname[0] || 'ส').toUpperCase();
}

// Override existing saveProfile to also update cust DB
function saveProfile() {
  const fn = document.getElementById('p-fname').value.trim();
  const ln = document.getElementById('p-lname').value.trim();
  const em = document.getElementById('p-email').value.trim();
  document.getElementById('p-display').textContent = fn + ' ' + ln;
  document.getElementById('uInitial').textContent = (fn[0] || 'ส');
  // persist to custDB if logged in
  const cust = getCurrentCust();
  if (cust) {
    const db = getCustDB();
    db[cust.phone] = { ...cust, fname: fn, lname: ln, email: em };
    saveCustDB(db);
    refreshCustUI(db[cust.phone]);
  }
  toast('บันทึกแล้ว ✓', 'ok');
}

// ─── Boot: restore session ───────────────────────────
function bootCustAuth() {
  const cust  = getCurrentCust();
  const gate  = document.getElementById('booking-login-gate');
  const nudge = document.getElementById('map-login-nudge');
  const cont  = document.getElementById('booking-content');
  const badge = document.getElementById('cust-topbar-badge');
  const loginBtn = document.getElementById('cust-login-btn');
  if (cust) {
    if (badge)   badge.style.display   = '';
    if (loginBtn) loginBtn.style.display = 'none';
    if (gate)    gate.style.display    = 'none';
    if (nudge)   nudge.style.display   = 'none';
    if (cont)    cont.style.display    = '';
    refreshCustUI(cust);
    // Rebuild map so seats get toggleCart handler (not guest-lock)
    rebuildCustomerMap();
  } else {
    if (badge)   badge.style.display   = 'none';
    if (loginBtn) loginBtn.style.display = '';
    if (gate)    gate.style.display    = '';
    if (nudge)   nudge.style.display   = '';
    if (cont)    cont.style.display    = 'none';
    // Rebuild map so seats get guest-lock handler
    rebuildCustomerMap();
  }
}

init();
bootCustAuth();
</script>
<!-- ═══ MODAL: CUSTOMER AUTH (Login / Register) ═══ -->
<div class="overlay" id="modal-cust-auth">
  <div class="modal" style="max-width:380px">
    <div class="modal-hd">
      <h2 id="cust-auth-title">🔑 เข้าสู่ระบบ</h2>
      <button class="modal-close" onclick="closeModal('modal-cust-auth')">✕</button>
    </div>
    <!-- Tabs -->
    <div class="auth-tabs">
      <button class="auth-tab active" id="auth-tab-login" onclick="switchAuthTab('login')">🔑 เข้าสู่ระบบ</button>
      <button class="auth-tab" id="auth-tab-register" onclick="switchAuthTab('register')">📝 สมัครสมาชิก</button>
    </div>

    <!-- Login Panel -->
    <div id="auth-panel-login">
      <div class="fg">
        <label class="fl">เบอร์โทรศัพท์ *</label>
        <input class="fi" id="cl-phone" type="tel" maxlength="10" placeholder="08x-xxx-xxxx" autocomplete="tel">
      </div>
      <div class="fg" style="margin-top:8px">
        <label class="fl">รหัสผ่าน *</label>
        <div style="position:relative">
          <input class="fi" id="cl-pass" type="password" placeholder="รหัสผ่าน" autocomplete="current-password" onkeydown="if(event.key==='Enter')doCustLogin()">
          <span onclick="togglePassVis('cl-pass','cl-pass-eye')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--muted);font-size:.85rem" id="cl-pass-eye">👁</span>
        </div>
      </div>
      <div id="cl-login-error" style="display:none;color:var(--danger);font-size:.76rem;margin-top:8px;padding:7px 10px;background:rgba(224,92,92,.1);border:1px solid rgba(224,92,92,.25);border-radius:6px">❌ เบอร์โทรหรือรหัสผ่านไม่ถูกต้อง</div>
      <button class="btn btn-p btn-full" style="margin-top:14px" onclick="doCustLogin()">🔑 เข้าสู่ระบบ</button>
      <div style="text-align:center;margin-top:10px;font-size:.75rem;color:var(--muted)">ยังไม่มีบัญชี? <span onclick="switchAuthTab('register')" style="color:var(--gold2);cursor:pointer;font-weight:700">สมัครสมาชิก</span></div>
    </div>

    <!-- Register Panel -->
    <div id="auth-panel-register" style="display:none">
      <div class="fr">
        <div class="fg"><label class="fl">ชื่อ *</label><input class="fi" id="cr-fname" placeholder="ชื่อ"></div>
        <div class="fg"><label class="fl">นามสกุล *</label><input class="fi" id="cr-lname" placeholder="นามสกุล"></div>
      </div>
      <div class="fg" style="margin-top:4px">
        <label class="fl">เบอร์โทรศัพท์ * <span style="font-size:.68rem;color:var(--muted)">(ใช้เป็น Username)</span></label>
        <input class="fi" id="cr-phone" type="tel" maxlength="10" placeholder="08x-xxx-xxxx" autocomplete="tel">
      </div>
      <div class="fg" style="margin-top:8px">
        <label class="fl">อีเมล <span style="font-size:.68rem;color:var(--muted)">(ไม่บังคับ)</span></label>
        <input class="fi" id="cr-email" type="email" placeholder="example@email.com" autocomplete="email">
      </div>
      <div class="fg" style="margin-top:8px">
        <label class="fl">รหัสผ่าน * <span style="font-size:.68rem;color:var(--muted)">(อย่างน้อย 6 ตัวอักษร)</span></label>
        <div style="position:relative">
          <input class="fi" id="cr-pass" type="password" placeholder="ตั้งรหัสผ่าน" autocomplete="new-password">
          <span onclick="togglePassVis('cr-pass','cr-pass-eye')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--muted);font-size:.85rem" id="cr-pass-eye">👁</span>
        </div>
      </div>
      <div class="fg" style="margin-top:8px">
        <label class="fl">ยืนยันรหัสผ่าน *</label>
        <input class="fi" id="cr-pass2" type="password" placeholder="พิมพ์รหัสผ่านอีกครั้ง" autocomplete="new-password" onkeydown="if(event.key==='Enter')doCustRegister()">
      </div>
      <div id="cr-error" style="display:none;color:var(--danger);font-size:.76rem;margin-top:8px;padding:7px 10px;background:rgba(224,92,92,.1);border:1px solid rgba(224,92,92,.25);border-radius:6px"></div>
      <button class="btn btn-p btn-full" style="margin-top:14px" onclick="doCustRegister()">📝 สมัครสมาชิก</button>
      <div style="text-align:center;margin-top:10px;font-size:.75rem;color:var(--muted)">มีบัญชีแล้ว? <span onclick="switchAuthTab('login')" style="color:var(--gold2);cursor:pointer;font-weight:700">เข้าสู่ระบบ</span></div>
    </div>
  </div>
</div>

<!-- ═══ MODAL: CUSTOMER PROFILE ═══ -->
<div class="overlay" id="modal-cust-profile">
  <div class="modal" style="max-width:380px">
    <div class="modal-hd">
      <h2>👤 ข้อมูลของฉัน</h2>
      <button class="modal-close" onclick="closeModal('modal-cust-profile')">✕</button>
    </div>
    <!-- Avatar + name -->
    <div style="text-align:center;padding:8px 0 16px">
      <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold2));display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;color:#000;margin:0 auto 10px" id="cp-avatar">ส</div>
      <div style="font-family:'Noto Serif Thai',serif;font-size:1rem;font-weight:700" id="cp-displayname">—</div>
      <div style="font-size:.74rem;color:var(--muted);margin-top:3px" id="cp-phone-display">—</div>
    </div>
    <div class="divider"></div>
    <div class="fg"><label class="fl">ชื่อ *</label><input class="fi" id="cp-fname" placeholder="ชื่อ"></div>
    <div class="fg" style="margin-top:6px"><label class="fl">นามสกุล *</label><input class="fi" id="cp-lname" placeholder="นามสกุล"></div>
    <div class="fg" style="margin-top:6px">
      <label class="fl">เบอร์โทร</label>
      <input class="fi" id="cp-phone" type="tel" maxlength="10" placeholder="08x-xxx-xxxx" readonly style="opacity:.55;cursor:not-allowed">
    </div>
    <div class="fg" style="margin-top:6px"><label class="fl">อีเมล</label><input class="fi" id="cp-email" type="email" placeholder="example@email.com"></div>
    <div class="divider"></div>
    <div style="display:flex;gap:8px">
      <button class="btn btn-d btn-sm" onclick="doCustLogout()">🚪 ออกจากระบบ</button>
      <button class="btn btn-p" style="flex:1" onclick="saveCustProfile()">💾 บันทึก</button>
    </div>
  </div>
</div>

<!-- ═══ MODAL: LOGIN ═══ -->
<div class="overlay" id="modal-login">
  <div class="modal" style="max-width:340px">
    <div class="modal-hd">
      <h2>🔐 เข้าสู่ระบบเจ้าของร้าน</h2>
      <button class="modal-close" onclick="closeLoginModal()">✕</button>
    </div>
    <div class="fg">
      <label class="fl">Username</label>
      <input class="fi" id="login-id" placeholder="กรอก Username" autocomplete="off">
    </div>
    <div class="fg" style="margin-top:10px">
      <label class="fl">Password</label>
      <div style="position:relative">
        <input class="fi" id="login-pass" type="password" placeholder="กรอก Password" autocomplete="off" onkeydown="if(event.key==='Enter')doLogin()">
        <span onclick="toggleLoginPass()" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--muted);font-size:.85rem" id="login-eye">👁</span>
      </div>
    </div>
    <div id="login-error" style="display:none;color:var(--danger);font-size:.78rem;margin-top:8px;padding:7px 10px;background:rgba(224,92,92,.1);border:1px solid rgba(224,92,92,.25);border-radius:6px">❌ Username หรือ Password ไม่ถูกต้อง</div>
    <button class="btn btn-p btn-full" style="margin-top:14px" onclick="doLogin()">เข้าสู่ระบบ</button>
  </div>
</div>

</body>
</html>
