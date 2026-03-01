<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php';

// เช็คสิทธิ์ (ต้องล็อกอิน)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        // 🔹 1. ดึงข้อมูลทั้งหมด (Read)
        case 'read':
            $stmt = $conn->query("SELECT * FROM equipments ORDER BY id DESC");
            $data = $stmt->fetchAll();
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;

        // 🔹 2. ดึงข้อมูลแค่ 1 รายการเพื่อเอาไปใส่ฟอร์มแก้ไข (Get Single)
        case 'get':
            $id = $_GET['id'] ?? 0;
            $stmt = $conn->prepare("SELECT * FROM equipments WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch();
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;

        // 🔹 3. เพิ่มข้อมูลใหม่ (Create)
        case 'create':
            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            $qty = (int)($_POST['total_qty'] ?? 0);

            if (empty($name) || $qty <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกชื่อและจำนวนให้ถูกต้อง']);
                exit;
            }

            // ตอนสร้างใหม่ จำนวนที่พร้อมยืม (available) จะเท่ากับจำนวนทั้งหมด (total)
            $stmt = $conn->prepare("INSERT INTO equipments (name, description, total_qty, available_qty) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $desc, $qty, $qty]);
            echo json_encode(['status' => 'success', 'message' => 'เพิ่มอุปกรณ์เรียบร้อย']);
            break;

        // 🔹 4. อัปเดตข้อมูล (Update)
        case 'update':
            $id = $_POST['id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            $qty = (int)($_POST['total_qty'] ?? 0);
            $available = (int)($_POST['available_qty'] ?? 0);

            $stmt = $conn->prepare("UPDATE equipments SET name=?, description=?, total_qty=?, available_qty=? WHERE id=?");
            $stmt->execute([$name, $desc, $qty, $available, $id]);
            echo json_encode(['status' => 'success', 'message' => 'อัปเดตข้อมูลเรียบร้อย']);
            break;

        // 🔹 5. ลบข้อมูล (Delete)
        case 'delete':
            $id = $_POST['id'] ?? 0;
            $stmt = $conn->prepare("DELETE FROM equipments WHERE id=?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'ลบข้อมูลเรียบร้อย']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid Action']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>