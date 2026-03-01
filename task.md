### 3. `task.md` - แผนการทำงาน (Checklist)

```markdown
# Project Tasks & Milestones

## Phase 1: Database & Login (🔥 กำลังดำเนินการ)
- [X] สร้างไฟล์ `docker-compose.yml` สำหรับ PHP และ MySQL
- [X] นำเข้าโค้ด SQL เพื่อสร้างโครงสร้างฐานข้อมูลเริ่มต้น
- [ ] สร้างไฟล์ `config/database.php` เชื่อมต่อด้วย PDO
- [ ] ออกแบบหน้า UI สำหรับ Login ด้วย Tailwind CSS
- [ ] เขียนโค้ดฝั่ง Client (AJAX) ส่งข้อมูล Login
- [ ] เขียนโค้ดฝั่ง Server (`api/auth.php`) ตรวจสอบ User พร้อมป้องกัน SQL Injection
- [ ] นำ jQuery Confirm มาใช้แจ้งเตือนผลการ Login (สำเร็จ/ไม่สำเร็จ)

## Phase 2: Equipment Management (CRUD)
- [ ] ออกแบบหน้า Dashboard สำหรับแสดงรายการอุปกรณ์
- [ ] สร้างฟอร์มเพิ่ม/แก้ไขข้อมูลอุปกรณ์ (ใช้ Modal + AJAX)
- [ ] เขียน API (`api/equipment.php`) สำหรับจัดการข้อมูล (Create, Read, Update, Delete)
- [ ] ทำระบบยืนยันการลบข้อมูลด้วย jQuery Confirm

## Phase 3: Borrow-Return System
- [ ] สร้าง UI สำหรับให้นักศึกษากดยืมอุปกรณ์
- [ ] เขียน Logic ตัดสต๊อก `available_qty` เมื่อยืมสำเร็จ
- [ ] สร้างหน้าประวัติการยืม-คืน สำหรับนักศึกษาและ Admin
- [ ] เขียน Logic การคืนอุปกรณ์ และอัปเดตสต๊อกให้กลับมาเหมือนเดิม