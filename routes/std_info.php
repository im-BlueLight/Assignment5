<?php

$data = ["title" => "ข้อมูลนักเรียน"];

$student_id = $_SESSION['student_id'];
$std_info = getStudentInfo($student_id);
$data = array_merge($data, $std_info);

$enrollments = getEnrolledCourses($student_id);
$data['enrollments'] = $enrollments;

renderView('std_info', $data);