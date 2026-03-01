# System Architecture & Database Design

## 📂 โครงสร้างโฟลเดอร์ (Directory Structure)
```text
/
├── config/
│   └── database.php       # ไฟล์ตั้งค่าการเชื่อมต่อ PDO
├── public/                # ไฟล์ที่ให้ผู้ใช้เข้าถึงได้โดยตรง
│   ├── index.php          # หน้าแรก / หน้า Login
│   ├── dashboard.php      # หน้าหลักหลัง Login
│   ├── assets/            # CSS, JS, Images
│   └── js/
│       └── main.js        # จัดการ AJAX และ UI Events
├── api/                   # ฝั่ง Backend สำหรับรับ Request จาก AJAX
│   ├── auth.php           # จัดการ Login/Logout
│   ├── equipment.php      # จัดการ CRUD อุปกรณ์
│   └── borrow.php         # จัดการการยืม-คืน
├── docker-compose.yml     # ตั้งค่า Docker
└── README.md