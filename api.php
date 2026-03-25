<?php
// =====================================================
// api.php — SUNSHINE Booking System API (Fixed)
// วางไฟล์นี้ไว้โฟลเดอร์เดียวกับ index.php
// =====================================================

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// ── Database Config ──────────────────────────────────
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "restaurant_db";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");
if ($conn->connect_error) {
    json_error("DB connection failed: " . $conn->connect_error, 500);
}

// ── Router ────────────────────────────────────────────
$action = $_GET['action'] ?? '';
$body   = json_decode(file_get_contents('php://input'), true) ?? [];
if (!$action && isset($body['action'])) $action = $body['action'];

switch ($action) {

    // ════════════════════════════════════
    // BOOKINGS
    // ════════════════════════════════════

    case 'get_bookings':
        $date = $_GET['date'] ?? '';
        if ($date) {
            $stmt = $conn->prepare("SELECT * FROM bookings WHERE book_date=? ORDER BY created_at DESC");
            $stmt->bind_param("s", $date);
        } else {
            $stmt = $conn->prepare("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 500");
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($rows as &$r) {
            $r['seats'] = json_decode($r['seats'], true) ?? [];
        }
        json_ok(['bookings' => $rows]);
        break;

    case 'create_booking':
        $d = $body;

        // ── Validate required fields ──
        $customer = trim($d['customer'] ?? '');
        $phone    = trim($d['phone']    ?? '');
        $book_date = trim($d['date']    ?? '');
        if (!$customer) json_error('กรุณาระบุชื่อผู้จอง');
        if (!$phone)    json_error('กรุณาระบุเบอร์โทร');
        if (!$book_date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $book_date)) json_error('วันที่ไม่ถูกต้อง');

        // ── Validate persons server-side ──
        $persons = max(1, min(30, intval($d['persons'] ?? 1)));

        // ── Check seat availability ──
        $seats_req = $d['seats'] ?? [];
        if (empty($seats_req)) json_error('กรุณาเลือกที่นั่ง');
        if (count($seats_req) > 6) json_error('เลือกที่นั่งได้สูงสุด 6 ที่');

        // หาที่นั่งที่จองแล้วในวันเดียวกัน
        $placeholders = implode(',', array_fill(0, count($seats_req), '?'));
        $chkSql = "SELECT b.seats FROM bookings b
                   WHERE b.book_date = ? AND b.status != 'cancelled'";
        $chkStmt = $conn->prepare($chkSql);
        $chkStmt->bind_param("s", $book_date);
        $chkStmt->execute();
        $chkRows = $chkStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $takenSeats = [];
        foreach ($chkRows as $row) {
            $arr = json_decode($row['seats'], true) ?? [];
            $takenSeats = array_merge($takenSeats, $arr);
        }
        $conflict = array_intersect($seats_req, $takenSeats);
        if (!empty($conflict)) {
            json_error('ที่นั่ง ' . implode(', ', $conflict) . ' ถูกจองแล้วในวันนี้');
        }

        // ── Enforce booking_mode from DB ──
        $settRow = $conn->query("SELECT booking_mode, acct_name, acct_number, acct_bank FROM settings WHERE id=1")->fetch_assoc();
        $dbMode = $settRow['booking_mode'] ?? 'free';

        // ── Generate unique booking ID ──
        $res = $conn->query("SELECT COUNT(*) AS cnt FROM bookings");
        $cnt = $res->fetch_assoc()['cnt'] + 1;
        $id  = 'BK' . str_pad($cnt, 3, '0', STR_PAD_LEFT);
        // ป้องกัน id ซ้ำ
        for ($tries = 0; $tries < 50; $tries++) {
            $chk = $conn->prepare("SELECT id FROM bookings WHERE id=?");
            $chk->bind_param("s", $id);
            $chk->execute();
            if ($chk->get_result()->num_rows === 0) break;
            $cnt++; $id = 'BK' . str_pad($cnt, 3, '0', STR_PAD_LEFT);
        }

        $customer   = substr($customer, 0, 100);
        $phone      = substr($phone, 0, 20);
        $date_label = substr($d['dateLabel'] ?? $book_date, 0, 80);
        $book_time  = substr($d['time'] ?? '18:00', 0, 10);
        $note       = substr($d['note'] ?? '', 0, 500);
        $seats_json = json_encode($seats_req);
        $status     = 'pending';
        $slip       = ($dbMode === 'paid') ? ($d['slip'] ?? null) : null;

        $stmt = $conn->prepare(
            "INSERT INTO bookings (id,customer,phone,book_date,date_label,book_time,persons,note,seats,status,mode,slip)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?)"
        );
        $stmt->bind_param("sssssssissss",
            $id, $customer, $phone, $book_date, $date_label,
            $book_time, $persons, $note, $seats_json, $status, $dbMode, $slip
        );
        if ($stmt->execute()) {
            json_ok(['id' => $id, 'mode' => $dbMode, 'message' => 'บันทึกการจองสำเร็จ']);
        } else {
            json_error('บันทึกล้มเหลว: ' . $stmt->error);
        }
        break;

    case 'update_booking_status':
        $id     = $body['id']     ?? '';
        $status = $body['status'] ?? '';
        if (!in_array($status, ['confirmed','cancelled'])) json_error('status ไม่ถูกต้อง');
        if (!$id) json_error('id ต้องระบุ');

        $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
        $stmt->bind_param("ss", $status, $id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            json_ok(['message' => "อัปเดตสถานะ $id → $status สำเร็จ"]);
        } else {
            json_error('ไม่พบ booking หรืออัปเดตล้มเหลว');
        }
        break;

    // ════════════════════════════════════
    // SEAT CLOSED
    // ════════════════════════════════════

    case 'get_seat_closed':
        $date = $_GET['date'] ?? date('Y-m-d');
        $stmt = $conn->prepare("SELECT seat_id, is_closed FROM seat_closed WHERE book_date=?");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $map  = [];
        foreach ($rows as $r) $map[$r['seat_id']] = (bool)$r['is_closed'];
        json_ok(['closedSeats' => $map]);
        break;

    case 'set_seat_closed':
        $date   = $body['date']   ?? '';
        $seatId = $body['seatId'] ?? '';
        $closed = ($body['closed'] == 1) ? 1 : 0;
        if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) json_error('date ไม่ถูกต้อง');
        if (!$seatId) json_error('seatId ต้องระบุ');
        $seatId = substr(strip_tags($seatId), 0, 20);

        $stmt = $conn->prepare(
            "INSERT INTO seat_closed (book_date, seat_id, is_closed)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE is_closed=VALUES(is_closed)"
        );
        $stmt->bind_param("ssi", $date, $seatId, $closed);
        if ($stmt->execute()) {
            json_ok(['message' => ($closed ? "ปิด" : "เปิด") . " $seatId วัน $date สำเร็จ"]);
        } else {
            json_error('บันทึกล้มเหลว: ' . $stmt->error);
        }
        break;

    case 'set_zone_closed':
        $date    = $body['date']    ?? '';
        $seatIds = $body['seatIds'] ?? [];
        $closed  = ($body['closed'] == 1) ? 1 : 0;
        if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) json_error('date ไม่ถูกต้อง');
        if (empty($seatIds)) json_error('seatIds ต้องระบุ');

        $conn->begin_transaction();
        try {
            foreach ($seatIds as $rawSid) {
                $sid = substr(strip_tags((string)$rawSid), 0, 20);
                if (!$sid) continue;
                $stmt = $conn->prepare(
                    "INSERT INTO seat_closed (book_date, seat_id, is_closed)
                     VALUES (?, ?, ?)
                     ON DUPLICATE KEY UPDATE is_closed=VALUES(is_closed)"
                );
                $stmt->bind_param("ssi", $date, $sid, $closed);
                $stmt->execute();
                $stmt->close();
            }
            $conn->commit();
            json_ok(['message' => "บันทึก zone " . ($closed ? "ปิด" : "เปิด") . " สำเร็จ " . count($seatIds) . " ที่นั่ง"]);
        } catch (Exception $e) {
            $conn->rollback();
            json_error('บันทึกล้มเหลว: ' . $e->getMessage());
        }
        break;

    // ════════════════════════════════════
    // SETTINGS
    // ════════════════════════════════════

    case 'get_settings':
        $row = $conn->query("SELECT * FROM settings WHERE id=1")->fetch_assoc();
        json_ok(['settings' => $row]);
        break;

    case 'save_settings':
        $d = $body;
        $shopName    = substr($d['shopName']    ?? 'SUNSHINE', 0, 100);
        $acctName    = substr($d['acctName']    ?? '', 0, 100);
        $acctNumber  = substr($d['acctNumber']  ?? '', 0, 50);
        $acctBank    = substr($d['acctBank']    ?? '', 0, 50);
        $bookingMode = in_array($d['bookingMode'] ?? '', ['free','paid']) ? $d['bookingMode'] : 'free';

        $stmt = $conn->prepare(
            "INSERT INTO settings (id, shop_name, acct_name, acct_number, acct_bank, booking_mode)
             VALUES (1, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               shop_name=VALUES(shop_name),
               acct_name=VALUES(acct_name),
               acct_number=VALUES(acct_number),
               acct_bank=VALUES(acct_bank),
               booking_mode=VALUES(booking_mode)"
        );
        $stmt->bind_param("sssss", $shopName, $acctName, $acctNumber, $acctBank, $bookingMode);
        if ($stmt->execute()) {
            json_ok(['message' => 'บันทึกการตั้งค่าสำเร็จ']);
        } else {
            json_error('บันทึกล้มเหลว');
        }
        break;

    // ════════════════════════════════════
    // PROMOS
    // ════════════════════════════════════

    case 'get_promos':
        $rows = $conn->query(
            "SELECT id, title, subtitle, color, img, sort_order FROM promos ORDER BY sort_order ASC, id ASC"
        )->fetch_all(MYSQLI_ASSOC);
        json_ok(['promos' => $rows]);
        break;

    case 'save_promo':
        $d = $body;
        $title    = substr($d['title']    ?? '', 0, 150);
        $subtitle = substr($d['subtitle'] ?? '', 0, 200);
        $color    = substr($d['color']    ?? 'linear-gradient(135deg,#1a0533,#3a0966)', 0, 200);
        $img      = $d['img'] ?? null;
        $pid      = intval($d['id'] ?? 0);

        if ($pid > 0) {
            $stmt = $conn->prepare("UPDATE promos SET title=?,subtitle=?,color=?,img=? WHERE id=?");
            $stmt->bind_param("ssssi", $title, $subtitle, $color, $img, $pid);
        } else {
            $maxOrd = $conn->query("SELECT COALESCE(MAX(sort_order),0)+1 AS m FROM promos")->fetch_assoc()['m'];
            $stmt   = $conn->prepare("INSERT INTO promos (title,subtitle,color,img,sort_order) VALUES (?,?,?,?,?)");
            $stmt->bind_param("ssssi", $title, $subtitle, $color, $img, $maxOrd);
        }
        if ($stmt->execute()) {
            $newId = $pid > 0 ? $pid : $conn->insert_id;
            json_ok(['id' => $newId, 'message' => 'บันทึกโปรโมชันสำเร็จ']);
        } else {
            json_error('บันทึกล้มเหลว');
        }
        break;

    case 'delete_promo':
        $pid = intval($body['id'] ?? 0);
        if (!$pid) json_error('id ต้องระบุ');
        $stmt = $conn->prepare("DELETE FROM promos WHERE id=?");
        $stmt->bind_param("i", $pid);
        if ($stmt->execute()) {
            json_ok(['message' => 'ลบโปรโมชันสำเร็จ']);
        } else {
            json_error('ลบล้มเหลว');
        }
        break;

    default:
        json_error("action '$action' ไม่รู้จัก", 404);
}

$conn->close();

function json_ok(array $data): void {
    echo json_encode(array_merge(['success' => true], $data), JSON_UNESCAPED_UNICODE);
    exit;
}
function json_error(string $msg, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}
