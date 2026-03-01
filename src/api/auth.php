<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// ดึงไฟล์เชื่อมต่อฐานข้อมูล
require_once '../config/db.php'; 

// ตรวจสอบว่าเป็นการส่งข้อมูลแบบ POST หรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // ตรวจสอบการกรอกข้อมูลเบื้องต้น
    if (empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
        exit;
    }

    try {
        // ใช้ PDO Prepare Statement ค้นหาข้อมูลผู้ใช้ (ป้องกัน SQL Injection)
        $sql = "SELECT id, student_id, password_hash, full_name, role FROM users WHERE student_id = :username LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        // ตรวจสอบว่าพบผู้ใช้ และรหัสผ่านตรงกันหรือไม่ (ใช้ password_verify แกะ Hash)
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // สร้าง Session เก็บข้อมูลผู้ใช้ที่ล็อกอินสำเร็จ
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            echo json_encode([
                'status' => 'success', 
                'message' => 'ยินดีต้อนรับคุณ ' . $user['full_name'],
                'redirect' => 'dashboard.php' // หน้าที่จะให้เด้งไปหลังจากล็อกอินสำเร็จ
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'รหัสนักศึกษาหรือรหัสผ่านไม่ถูกต้อง!']);
        }

    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method']);
}
?>