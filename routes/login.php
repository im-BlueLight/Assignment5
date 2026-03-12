<?php

$data = ["title" => "เข้าสู่ระบบ"];

global $conn;

//ถ้า Login อยู่แล้ว ห้ามเข้าหน้านี้
if (isset($_SESSION['student_id'])) {
    header("Location: /");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // เรียกใช้ฟังก์ชันจาก databases/users.php
    $user = getStudentByEmail($email);

    if ($user) {
        // ตรวจสอบรหัสผ่านที่ hash แล้ว
        if (password_verify($password, $user['password'])) {
            $_SESSION['student_id'] = $user['student_id'];


            header("Location: /");
            exit;
        } else {
            $data["error"] = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $data["error"] = "ไม่พบอีเมลนี้ในระบบ";
    }
}

renderView('login', $data);
