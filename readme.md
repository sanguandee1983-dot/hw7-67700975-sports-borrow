# Sports Borrowing System (ระบบยืม-คืนอุปกรณ์กีฬา)

## 📝 ภาพรวมโปรเจกต์
ระบบบริหารจัดการการยืมและคืนอุปกรณ์กีฬา ออกแบบมาเพื่อให้บุคลากรและนักศึกษาใช้งานได้ง่าย สะดวก และรวดเร็ว ระบบนี้เน้นประสบการณ์ผู้ใช้ (UX) ที่ลื่นไหลผ่านเทคโนโลยี AJAX และมีความปลอดภัยสูงในการจัดการข้อมูล

## 🛠️ Tech Stack
* **Frontend:** HTML5, Tailwind CSS, jQuery, AJAX, jQuery Confirm
* **Backend:** PHP 8+ (PDO - PHP Data Objects)
* **Database:** MySQL
* **Infrastructure:** Docker & Docker Compose

## 🚀 วิธีการติดตั้งและรันโปรเจกต์ด้วย Docker
1. Clone โปรเจกต์นี้ลงในเครื่องของคุณ
2. เปิด Terminal/Command Prompt ในโฟลเดอร์โปรเจกต์
3. รันคำสั่ง `docker-compose up -d` เพื่อสร้างและเปิดใช้งาน Container (Web Server & Database)
4. เข้าใช้งานระบบผ่านเบราว์เซอร์ที่ `http://localhost:8000` (หรือพอร์ตที่กำหนดไว้ใน `docker-compose.yml`)
5. หากต้องการปิดระบบ ให้ใช้คำสั่ง `docker-compose down`