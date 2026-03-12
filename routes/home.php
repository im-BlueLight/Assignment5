<?php

$data = ["title" => "หน้าแรก"];

if (isset($_SESSION['student_id'])) {
    $student_id = $_SESSION['student_id'];
    $student_info = getStudentInfo($student_id);
    $data['student_info'] = $student_info;
}

renderView('home', $data);