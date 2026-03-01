<?php
session_start();
// 🔒 เช็ค Session ถ้ายังไม่ได้ Login ให้เด้งกลับไปหน้า index
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการอุปกรณ์ | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style> body { font-family: 'Kanit', sans-serif; background-color: #f8fafc; } </style>
</head>
<body class="text-slate-800">

    <nav class="bg-cyan-700 shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 flex justify-between h-16 items-center text-white">
            <div class="font-bold text-xl flex items-center gap-2">
                <i class="fa-solid fa-basketball"></i> Sports System
            </div>
            <div class="flex gap-4 items-center text-sm md:text-base">
                <a href="dashboard.php" class="hover:text-cyan-200 transition">หน้าหลัก</a>
                <a href="equipments.php" class="text-cyan-200 font-semibold border-b-2 border-cyan-200 pb-1">จัดการอุปกรณ์</a>
                <a href="borrow.php" class="hover:text-cyan-200 transition">ยืมอุปกรณ์</a>
                <div class="border-l border-cyan-500 h-6 mx-2 hidden md:block"></div>
                <span class="hidden md:inline">สวัสดี, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></span>
                <button onclick="logout()" class="bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded-lg text-sm transition flex items-center gap-1 shadow-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> <span class="hidden md:inline">ออก</span>
                </button>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">จัดการอุปกรณ์กีฬา (CRUD)</h1>
                <p class="text-slate-500 text-sm">เพิ่ม ลบ และแก้ไข ข้อมูลอุปกรณ์กีฬาในคลัง</p>
            </div>
            <button onclick="openModal('create')" class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-lg font-medium transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> เพิ่มอุปกรณ์ใหม่
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 font-semibold w-16">ID</th>
                            <th class="px-6 py-4 font-semibold">ชื่อและรายละเอียดอุปกรณ์</th>
                            <th class="px-6 py-4 font-semibold text-center w-32">จำนวนทั้งหมด</th>
                            <th class="px-6 py-4 font-semibold text-center w-32">พร้อมยืม</th>
                            <th class="px-6 py-4 font-semibold text-center w-32">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody" class="divide-y divide-slate-100">
                        <tr><td colspan="5" class="text-center py-8 text-slate-500"><i class="fa-solid fa-spinner fa-spin mr-2"></i>กำลังโหลดข้อมูล...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="equipmentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden transform transition-all">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                <h3 class="text-lg font-bold text-slate-800" id="modalTitle">เพิ่มอุปกรณ์ใหม่</h3>
                <button type="button" onclick="closeModal()" class="text-slate-400 hover:text-red-500 transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form id="equipmentForm" class="p-6 space-y-4">
                <input type="hidden" id="eq_id" name="id">
                <input type="hidden" id="eq_action" name="action" value="create">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ชื่ออุปกรณ์ <span class="text-red-500">*</span></label>
                    <input type="text" id="eq_name" name="name" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition" placeholder="เช่น ลูกฟุตบอล">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">รายละเอียด</label>
                    <textarea id="eq_desc" name="description" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition" placeholder="ระบุยี่ห้อ หรือขนาด..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">จำนวนทั้งหมด <span class="text-red-500">*</span></label>
                        <input type="number" id="eq_total" name="total_qty" min="1" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition">
                    </div>
                    <div id="div_available" class="hidden">
                        <label class="block text-sm font-medium text-slate-700 mb-1">พร้อมยืม (ชิ้น) <span class="text-red-500">*</span></label>
                        <input type="number" id="eq_available" name="available_qty" min="0" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition">
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg font-medium transition">ยกเลิก</button>
                    <button type="submit" id="btnSave" class="px-4 py-2 text-white bg-cyan-600 hover:bg-cyan-500 rounded-lg font-medium transition flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-save"></i> บันทึกข้อมูล
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // API URL (ชี้ไปที่ไฟล์ API ของคุณ)
        const API_URL = '../api/equipment_action.php';

        $(document).ready(function() {
            loadData(); // โหลดข้อมูลทันทีเมื่อเปิดหน้า
        });

        // 1. ฟังก์ชันดึงข้อมูลมาแสดงในตาราง (Read)
        function loadData() {
            $.ajax({
                url: API_URL,
                type: 'GET',
                data: { action: 'read' },
                dataType: 'json',
                success: function(res) {
                    if(res.status === 'success') {
                        let rows = '';
                        if(res.data.length === 0) {
                            rows = '<tr><td colspan="5" class="text-center py-8 text-slate-500">ไม่มีข้อมูลอุปกรณ์ในระบบ</td></tr>';
                        } else {
                            res.data.forEach(item => {
                                let badgeClass = item.available_qty > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700';
                                
                                rows += `
                                    <tr class="hover:bg-slate-50 transition border-b border-slate-50">
                                        <td class="px-6 py-4">${item.id}</td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-800">${item.name}</div>
                                            <div class="text-xs text-slate-500 mt-1">${item.description || '-'}</div>
                                        </td>
                                        <td class="px-6 py-4 text-center font-medium">${item.total_qty}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="${badgeClass} px-2 py-1 rounded-full text-xs font-bold">${item.available_qty}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <button onclick="openModal('update', ${item.id})" class="text-amber-500 hover:text-amber-700 mx-1 p-2 bg-amber-50 rounded-lg transition" title="แก้ไข">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button onclick="deleteItem(${item.id})" class="text-red-500 hover:text-red-700 mx-1 p-2 bg-red-50 rounded-lg transition" title="ลบ">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </td>
                                    </tr>
                                `;
                            });
                        }
                        $('#tableBody').html(rows);
                    }
                },
                error: function() {
                    $('#tableBody').html('<tr><td colspan="5" class="text-center py-8 text-red-500">เกิดข้อผิดพลาดในการโหลดข้อมูล</td></tr>');
                }
            });
        }

        // 2. ฟังก์ชันจัดการ Modal (เปิด/ปิด และตั้งค่าฟอร์ม)
        const modal = $('#equipmentModal');

        function openModal(mode, id = null) {
            $('#equipmentForm')[0].reset(); 
            $('#eq_action').val(mode);

            if(mode === 'create') {
                $('#modalTitle').text('เพิ่มอุปกรณ์ใหม่');
                $('#div_available').hide(); 
                $('#eq_available').removeAttr('required');
                modal.css('display', 'flex').hide().fadeIn(200);
            } 
            else if(mode === 'update') {
                $('#modalTitle').text('แก้ไขข้อมูลอุปกรณ์');
                $('#div_available').show(); 
                $('#eq_available').attr('required', true);
                
                $.ajax({
                    url: API_URL,
                    type: 'GET',
                    data: { action: 'get', id: id },
                    dataType: 'json',
                    success: function(res) {
                        if(res.status === 'success') {
                            let d = res.data;
                            $('#eq_id').val(d.id);
                            $('#eq_name').val(d.name);
                            $('#eq_desc').val(d.description);
                            $('#eq_total').val(d.total_qty);
                            $('#eq_available').val(d.available_qty);
                            modal.css('display', 'flex').hide().fadeIn(200);
                        }
                    }
                });
            }
        }

        function closeModal() {
            modal.fadeOut(200);
        }

        // 3. ฟังก์ชันบันทึกข้อมูล (Create & Update)
        $('#equipmentForm').on('submit', function(e) {
            e.preventDefault();
            let btn = $('#btnSave');
            let originalText = btn.html();
            btn.html('<i class="fa-solid fa-spinner fa-spin"></i> กำลังบันทึก...').prop('disabled', true);

            $.ajax({
                url: API_URL,
                type: 'POST',
                data: $(this).serialize(), 
                dataType: 'json',
                success: function(res) {
                    btn.html(originalText).prop('disabled', false);
                    if(res.status === 'success') {
                        closeModal();
                        loadData(); 
                        $.alert({ title: '🎉 สำเร็จ!', content: res.message, type: 'green', theme: 'modern' });
                    } else {
                        $.alert({ title: '🚨 ขัดข้อง!', content: res.message, type: 'red', theme: 'modern' });
                    }
                },
                error: function() {
                    btn.html(originalText).prop('disabled', false);
                    $.alert({ title: '🔥 ระบบขัดข้อง', content: 'ไม่สามารถติดต่อ API ได้', type: 'red', theme: 'modern' });
                }
            });
        });

        // 4. ฟังก์ชันลบข้อมูล (Delete)
        function deleteItem(id) {
            $.confirm({
                title: 'ยืนยันการลบ?',
                content: 'คุณแน่ใจหรือไม่ว่าต้องการลบอุปกรณ์รายการนี้? ข้อมูลจะไม่สามารถกู้คืนได้',
                type: 'red',
                theme: 'modern',
                buttons: {
                    confirm: {
                        text: 'ลบข้อมูล',
                        btnClass: 'btn-red',
                        action: function () {
                            $.ajax({
                                url: API_URL,
                                type: 'POST',
                                data: { action: 'delete', id: id },
                                dataType: 'json',
                                success: function(res) {
                                    if(res.status === 'success') {
                                        loadData(); 
                                        $.alert({ title: 'ลบสำเร็จ!', content: res.message, type: 'green', theme: 'modern', autoClose: 'ok|1500' });
                                    } else {
                                        $.alert({ title: 'ผิดพลาด!', content: res.message, type: 'red', theme: 'modern' });
                                    }
                                }
                            });
                        }
                    },
                    cancel: { text: 'ยกเลิก' }
                }
            });
        }

        // 5. ฟังก์ชันออกจากระบบ (Logout)
        function logout() {
            $.confirm({
                title: 'ออกจากระบบ?',
                content: 'คุณต้องการออกจากระบบใช่หรือไม่?',
                type: 'red',
                theme: 'modern',
                buttons: {
                    confirm: {
                        text: 'ออกจากระบบ',
                        btnClass: 'btn-red',
                        action: function () {
                            window.location.href = '../api/logout.php'; 
                        }
                    },
                    cancel: { text: 'ยกเลิก' }
                }
            });
        }
    </script>
</body>
</html>