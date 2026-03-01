<?php
session_start();

// 🔒 ป้องกันการเข้าถึงโดยไม่ได้ Login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// ดึงข้อมูลจาก Session มาแสดงผล
$fullName = htmlspecialchars($_SESSION['full_name']);
$role = htmlspecialchars($_SESSION['role']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style> body { font-family: 'Kanit', sans-serif; background-color: #f8fafc; } </style>
</head>
<body class="text-slate-800">

    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-cyan-600 text-white rounded-lg flex items-center justify-center font-bold">
                            <i class="fa-solid fa-basketball"></i>
                        </div>
                        <span class="font-bold text-xl text-slate-700">Sports System</span>
                    </div>
                    
                    <div class="hidden md:flex items-center gap-6 mt-1">
                        <a href="dashboard.php" class="text-cyan-600 font-semibold border-b-2 border-cyan-600 pb-1">หน้าหลัก</a>
                        <a href="equipment.php" class="text-slate-500 hover:text-cyan-600 font-medium pb-1 transition-colors">จัดการอุปกรณ์</a>
                        <a href="borrow.php" class="text-slate-500 hover:text-cyan-600 font-medium pb-1 transition-colors">ยืมอุปกรณ์</a>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-semibold text-slate-700"><?php echo $fullName; ?></div>
                        <div class="text-xs text-slate-500 uppercase"><?php echo $role; ?></div>
                    </div>
                    <button id="btnLogout" class="text-slate-500 hover:text-red-500 transition-colors p-2 rounded-lg hover:bg-red-50" title="ออกจากระบบ">
                        <i class="fa-solid fa-right-from-bracket text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-6">ภาพรวมระบบ (Data Dashboard)</h1>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium">อุปกรณ์ทั้งหมดในคลัง</p>
                        <h3 class="text-2xl font-bold text-slate-700" id="stat-total">0</h3>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium">พร้อมให้ยืม (ชิ้น)</p>
                        <h3 class="text-2xl font-bold text-slate-700" id="stat-available">0</h3>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-hand-holding-hand"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium">กำลังถูกยืม (ชิ้น)</p>
                        <h3 class="text-2xl font-bold text-slate-700" id="stat-borrowed">0</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <h2 class="text-lg font-bold text-slate-800">จัดการอุปกรณ์กีฬา (Equipment CRUD)</h2>
                <?php if ($role === 'admin' || $role === 'staff'): ?>
                <button onclick="$('#equipmentModal').css('display', 'flex').hide().fadeIn(200);" class="bg-cyan-600 hover:bg-cyan-500 text-white px-4 py-2 rounded-lg font-medium transition flex items-center gap-2 text-sm shadow-sm">
                    <i class="fa-solid fa-plus"></i> เพิ่มอุปกรณ์ใหม่
                </button>
                <?php endif; ?>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 font-semibold">ID</th>
                            <th class="px-6 py-4 font-semibold">ชื่ออุปกรณ์</th>
                            <th class="px-6 py-4 font-semibold text-center">จำนวนทั้งหมด</th>
                            <th class="px-6 py-4 font-semibold text-center">พร้อมยืม</th>
                            <th class="px-6 py-4 font-semibold text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody id="equipmentTableBody" class="divide-y divide-slate-100">
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">1</td>
                            <td class="px-6 py-4 font-medium text-slate-800">ลูกบาสเกตบอล Spalding</td>
                            <td class="px-6 py-4 text-center">10</td>
                            <td class="px-6 py-4 text-center"><span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full text-xs font-semibold">8</span></td>
                            <td class="px-6 py-4 text-center">
                                <button class="text-blue-500 hover:text-blue-700 mx-1" title="ยืมอุปกรณ์"><i class="fa-solid fa-hand-holding"></i></button>
                                <?php if ($role === 'admin' || $role === 'staff'): ?>
                                <button class="text-amber-500 hover:text-amber-700 mx-1" title="แก้ไข"><i class="fa-solid fa-pen-to-square"></i></button>
                                <button class="text-red-500 hover:text-red-700 mx-1" title="ลบ"><i class="fa-solid fa-trash-can"></i></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            // ระบบ Logout
            $('#btnLogout').on('click', function() {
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
                                // ส่ง AJAX ไปทำลาย Session
                                $.ajax({
                                    url: 'api/logout.php',
                                    type: 'POST',
                                    success: function() {
                                        window.location.href = 'index.php';
                                    }
                                });
                            }
                        },
                        cancel: {
                            text: 'ยกเลิก'
                        }
                    }
                });
            });

            // ปิด Modal
            $('.closeModalBtn').on('click', function() {
                $('#equipmentModal').fadeOut(200);
            });
        });
    </script>
    
    <div id="equipmentModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden transform transition-all">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                <h3 class="text-lg font-bold text-slate-800" id="modalTitle">เพิ่มอุปกรณ์ใหม่</h3>
                <button type="button" class="text-slate-400 hover:text-red-500 transition closeModalBtn">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form id="equipmentForm" class="p-6 space-y-4">
                <input type="hidden" id="eq_id" name="id">
                <input type="hidden" id="eq_action" name="action" value="create">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ชื่ออุปกรณ์ *</label>
                    <input type="text" id="eq_name" name="name" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">รายละเอียด</label>
                    <textarea id="eq_desc" name="description" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">จำนวนทั้งหมด *</label>
                        <input type="number" id="eq_total" name="total_qty" min="1" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition">
                    </div>
                    <div id="div_available" class="hidden">
                        <label class="block text-sm font-medium text-slate-700 mb-1">พร้อมยืม (ชิ้น)</label>
                        <input type="number" id="eq_available" name="available_qty" min="0" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition">
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-2">
                    <button type="button" class="px-4 py-2 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg font-medium transition closeModalBtn">ยกเลิก</button>
                    <button type="submit" id="btnSaveEquipment" class="px-4 py-2 text-white bg-cyan-600 hover:bg-cyan-500 rounded-lg font-medium transition flex items-center gap-2">
                        <i class="fa-solid fa-save"></i> บันทึกข้อมูล
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>