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
    <title>ยืมอุปกรณ์ | ระบบยืม-คืนอุปกรณ์กีฬา</title>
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
                        <a href="dashboard.php" class="text-slate-500 hover:text-cyan-600 font-medium pb-1 transition-colors">หน้าหลัก</a>
                        <?php if ($role === 'admin' || $role === 'staff'): ?>
                        <a href="equipment.php" class="text-slate-500 hover:text-cyan-600 font-medium pb-1 transition-colors">จัดการอุปกรณ์</a>
                        <?php endif; ?>
                        <a href="borrow.php" class="text-cyan-600 font-semibold border-b-2 border-cyan-600 pb-1">ยืมอุปกรณ์</a>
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
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">ยืมอุปกรณ์กีฬา</h1>
            <p class="text-slate-500 text-sm">เลือกอุปกรณ์ที่ต้องการยืม ระบบจะทำการตัดสต๊อกอัตโนมัติ</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6" id="borrowGrid">
            <div class="col-span-full text-center py-12 text-slate-500">
                <i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i><br>กำลังโหลดข้อมูลอุปกรณ์...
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
                                $.ajax({
                                    url: '../api/logout.php',
                                    type: 'POST',
                                    success: function() {
                                        window.location.href = 'index.php';
                                    }
                                });
                            }
                        },
                        cancel: { text: 'ยกเลิก' }
                    }
                });
            });

            // โหลดข้อมูลการ์ด
            loadBorrowItems();
        });

        // ฟังก์ชันดึงข้อมูลมาสร้างการ์ด (จากโค้ดของคุณ)
        function loadBorrowItems() {
            $.ajax({
                url: '../api/equipment_action.php?action=read',
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    let cards = '';
                    if(res.data.length === 0) {
                        $('#borrowGrid').html('<div class="col-span-full text-center py-8 text-slate-500">ไม่มีอุปกรณ์ในระบบ</div>');
                        return;
                    }

                    res.data.forEach(item => {
                        let isAvailable = item.available_qty > 0;
                        let btnHtml = isAvailable 
                            ? `<button onclick="borrowItem(${item.id}, '${item.name}')" class="w-full bg-cyan-600 hover:bg-cyan-500 text-white py-2 rounded-lg font-medium transition flex justify-center items-center gap-2"><i class="fa-solid fa-hand-holding"></i> ยืมเลย</button>`
                            : `<button disabled class="w-full bg-slate-100 text-slate-400 py-2 rounded-lg font-medium cursor-not-allowed border border-slate-200"><i class="fa-solid fa-ban"></i> ของหมด</button>`;

                        cards += `
                            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col">
                                <h3 class="text-lg font-bold text-slate-800 mb-1">${item.name}</h3>
                                <p class="text-xs text-slate-500 mb-4 flex-grow line-clamp-2">${item.description || 'ไม่มีรายละเอียด'}</p>
                                
                                <div class="bg-slate-50 rounded-lg p-3 mb-4 border border-slate-100 flex justify-between items-center">
                                    <span class="text-slate-500 text-sm font-medium">พร้อมให้ยืม:</span>
                                    <span class="${isAvailable ? 'text-emerald-600' : 'text-red-500'} text-xl font-bold">${item.available_qty} <span class="text-sm font-normal">ชิ้น</span></span>
                                </div>
                                ${btnHtml}
                            </div>
                        `;
                    });
                    $('#borrowGrid').html(cards);
                },
                error: function() {
                    $('#borrowGrid').html('<div class="col-span-full text-center py-8 text-red-500">เกิดข้อผิดพลาดในการโหลดข้อมูล API</div>');
                }
            });
        }

        // ฟังก์ชันเวลายืมอุปกรณ์ (จากโค้ดของคุณ)
        function borrowItem(equipmentId, equipmentName) {
            $.confirm({
                title: 'ยืนยันการยืม',
                content: `คุณต้องการยืม <b>${equipmentName}</b> ใช่หรือไม่?`,
                type: 'blue',
                theme: 'modern',
                buttons: {
                    confirm: {
                        text: 'ยืนยันการยืม',
                        btnClass: 'btn-blue',
                        action: function () {
                            $.ajax({
                                url: '../api/borrow_action.php',
                                type: 'POST',
                                data: { equipment_id: equipmentId },
                                dataType: 'json',
                                success: function(res) {
                                    if(res.status === 'success') {
                                        $.alert({ 
                                            title: '🎉 สำเร็จ!', 
                                            content: res.message, 
                                            type: 'green', 
                                            theme: 'modern' 
                                        });
                                        loadBorrowItems(); // โหลดข้อมูลใหม่เพื่อตัดสต๊อกหน้าจอ
                                    } else {
                                        $.alert({ 
                                            title: '🚨 ข้อผิดพลาด', 
                                            content: res.message, 
                                            type: 'red', 
                                            theme: 'modern' 
                                        });
                                    }
                                },
                                error: function() {
                                    $.alert({ title: '🔥 ระบบขัดข้อง', content: 'ไม่สามารถติดต่อเซิร์ฟเวอร์ได้', type: 'red' });
                                }
                            });
                        }
                    },
                    cancel: { text: 'ยกเลิก' }
                }
            });
        }
    </script>
</body>
</html>