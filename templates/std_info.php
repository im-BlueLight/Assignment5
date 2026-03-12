<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<html>

<body>
    <?php include 'header.php'; ?>

    <h2>ข้อมูลนักเรียน</h2>
    <span>ชื่อ <?php echo $data["first_name"] ?></span> <br>
    <span>นามสกุล <?php echo $data["last_name"] ?></span> <br>
    <span>วันเกิด <?php echo $data["date_of_birth"] ?></span> <br>
    <span>เบอร์โทรศัพท์ <?php echo $data["phone_number"] ?></span>

    <h2>วิชาที่ลงทะเบียนเรียน</h2>
    <table>
        <tr>
            <td>รหัสวิชา</td>
            <td>ชื่อวิชา</td>
            <td>อาจารย์ผู้สอน</td>
            <td>วันที่ลงทะเบียน</td>
            <td></td>
        </tr>
        <?php foreach ($data["enrollments"] as $enrollment) { ?>
        <tr>
            <td><?php echo $enrollment["course_code"] ?></td>
            <td><?php echo $enrollment["course_name"] ?></td>
            <td><?php echo $enrollment["instructor"] ?></td>
            <td><?php echo $enrollment["enrollment_date"] ?></td>
            <td><a href="/enroll_delete?course_id=<?= $enrollment['course_id'] ?>"
            onclick="return confirm('แน่ใจแล้วหรือคะ หรือคะ ว่าจะถอนวิชา <?=  $enrollment['course_name']; ?>')"
            >ถอนรายวิชา</a></td>
        </tr>
        <?php } ?>
    </table>
</body>

</html>