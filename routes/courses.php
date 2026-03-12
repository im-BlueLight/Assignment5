<?php

$data = ["title" => "วิชาที่เปิดให้ลงทะเบียนเรียน"];

$courses = getCourses();
$data['courses'] = $courses;

renderView('courses', $data);