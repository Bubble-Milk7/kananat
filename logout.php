<?php
session_start(); // 1. เรียกใช้ Session เดิม
session_unset(); // 2. ล้างค่าตัวแปร Session ทั้งหมด (username, role, etc.)
session_destroy(); // 3. ทำลาย Session ทิ้ง

// 4. ส่งกลับไปหน้า Login
header("Location: login.php");
exit();
?>