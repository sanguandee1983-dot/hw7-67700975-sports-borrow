<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

// 1. ตรวจสอบสิทธิ์ว่า Login หรือยัง
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบก่อนทำรายการ']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $equipment_id = $_POST['equipment_id'] ?? 0;

    if (empty($equipment_id)) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบรหัสอุปกรณ์']);
        exit;
    }

    try {
        // 🔥 2. เริ่มต้น Transaction (ถ้าพังกลางทาง ระบบจะยกเลิกคำสั่งทั้งหมดอัตโนมัติ)
        $conn->beginTransaction();

        // 3. ตรวจสอบสต๊อก และล็อคข้อมูลชั่วคราวด้วย FOR UPDATE ป้องกันคนอื่นแย่งดึงข้อมูล
        $stmt_check = $conn->prepare("SELECT name, available_qty FROM equipments WHERE id = ? FOR UPDATE");
        $stmt_check->execute([$equipment_id]);
        $equipment = $stmt_check->fetch();

        if (!$equipment) {
            throw new Exception("ไม่พบอุปกรณ์นี้ในระบบ");
        }

        if ($equipment['available_qty'] <= 0) {
            throw new Exception("เสียใจด้วย! {$equipment['name']} ถูกยืมหมดแล้ว");
        }

        // 4. บันทึกประวัติการยืมลงตาราง borrow_records
        $stmt_insert = $conn->prepare("INSERT INTO borrow_records (user_id, equipment_id, borrow_qty, status) VALUES (?, ?, 1, 'borrowed')");
        $stmt_insert->execute([$user_id, $equipment_id]);

        // 5. ตัดสต๊อก available_qty ลง 1 ชิ้น
        $stmt_update = $conn->prepare("UPDATE equipments SET available_qty = available_qty - 1 WHERE id = ?");
        $stmt_update->execute([$equipment_id]);

        // 🔥 6. ยืนยันการทำรายการทั้งหมด (Commit)
        $conn->commit();

        echo json_encode([
            'status' => 'success', 
            'message' => "คุณได้ทำการยืม {$equipment['name']} สำเร็จแล้ว!"
        ]);

    } catch (Exception $e) {
        // 🚨 7. ถ้าระหว่างทางเกิด Error หรือโยน Exception ออกมา ให้ Rollback ข้อมูลกลับสู่สภาพเดิม
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        echo json_encode(['status' => 'error', 'message' => 'Database Error: ระบบขัดข้อง']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
}
?>