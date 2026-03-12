<?php

function getCourses() {
    global $conn;
    $stmt = $conn->prepare("SELECT * from courses");
    $stmt->execute();
    return $stmt->get_result();
}

function addEnrollment($student_id, $course_id) {
    global $conn;

    // เช็คว่าเคยลงวิชานี้ไปหรือยัง
    $check_sql = "SELECT enrollment_id FROM enrollment WHERE student_id = ? AND course_id = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("ii", $student_id, $course_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        return false;
    }

    // ถ้ายังไม่เคยลง ให้ทำการ Insert
    $sql = "INSERT INTO enrollment (student_id, course_id, enrollment_date) VALUES (?, ?, CURRENT_DATE)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $student_id, $course_id);

    return $stmt->execute();
}
