<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<html>
    <body>
        <?php include 'header.php'; ?>

        <h2>รายวิชาที่เปิดให้ลงทะเบียน</h2>
        <table>
            <tr>
                <td>รหัสวิชา</td>
                <td>ชื่อวิชา</td>
                <td>อาจารย์ผู้สอน</td>
                <td></td>
            </tr>
            <?php foreach ($data["courses"] as $course) { ?>
            <tr>
                <td><?php echo $course["course_code"] ?></td>
                <td><?php echo $course["course_name"] ?></td>
                <td><?php echo $course["instructor"] ?></td>
                <td><a href="/enroll_add?course_id=<?= $course['course_id'] ?>" 
                onclick="return confirm('แน่ใจแล้วหรือคะ หรือคะ ว่าจะลงทะเบียนวิชา <?=  $course['course_name']; ?>')"
                >ลงทะเบียน</a></td>
            </tr>
            <?php } ?>
        </table>
    </body>
</html>

