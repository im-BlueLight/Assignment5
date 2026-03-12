<?php

$hostname = 'localhost';
$dbName = 'enrollment';
$username = 'demo';
$password = '1234';
$conn = new mysqli($hostname, $username, $password, $dbName);

function getConnection()
{
    global $conn;
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // ตั้งค่าภาษาไทย
    $conn->set_charset("utf8mb4");
    return $conn;
}

require_once DATABASES_DIR . '/students.php';
require_once DATABASES_DIR . '/courses.php';