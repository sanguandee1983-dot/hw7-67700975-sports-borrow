# Contribution Guidelines

เพื่อให้โค้ดในโปรเจกต์นี้เป็นระเบียบ อ่านง่าย และทำงานร่วมกันได้ราบรื่น กรุณาปฏิบัติตามกฎดังนี้:

## 💻 Coding Standards
* **PHP:** * ใช้หลักการเขียนแบบ OOP หรือ Procedural ที่มีการแบ่งฟังก์ชันชัดเจน
    * ตัวแปรและฟังก์ชันใช้ `camelCase` (เช่น `$studentId`, `getUserData()`)
    * **บังคับ:** การ Query ฐานข้อมูลต้องใช้ `PDO Prepare Statements` เท่านั้น ห้ามนำตัวแปรไปต่อ String ใน SQL โดยตรงเด็ดขาด
* **Database:**
    * ชื่อตารางและชื่อคอลัมน์ใช้ `snake_case` (เช่น `borrow_records`, `user_id`)
* **JavaScript/AJAX:**
    * แยกไฟล์ JS ออกจาก HTML ให้ชัดเจน
    * จัดการ Error ทุกครั้งที่มีการเรียก AJAX (เช่น โชว์ jQuery Confirm เมื่อ API ล่ม)

## 📌 Git Commit Conventions
รูปแบบการเขียน Commit Message ให้ขึ้นต้นด้วย Prefix เหล่านี้:
* `feat:` เพิ่มฟีเจอร์ใหม่ (เช่น `feat: add AJAX login system`)
* `fix:` แก้ไขบั๊ก (เช่น `fix: correct available quantity calculation`)
* `docs:` แก้ไขเอกสาร (เช่น `docs: update readme with docker instructions`)
* `style:` ปรับ UI/CSS หรือจัด Format โค้ดที่ไม่มีผลกับ Logic
* `refactor:` ปรับปรุงโครงสร้างโค้ดเดิมให้ดีขึ้น