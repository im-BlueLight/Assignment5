<html>

<body>
    <?php include 'header.php' ?>

    <h1><?= $data['title']; ?></h1>

    <?php if (isset($_SESSION['student_id'])) { ?>

    <h2>สวัสดีฮ้าฟฟู่ว์ คุณ <?php echo $data['student_info']["first_name"] . " " . $data['student_info']["last_name"] ?></h2>

    <?php } else { ?> 
    <h2>กรุณาเข้าสู่ระบบก่อนนะคะ นะคะ</h2>
    <?php } ?>

</body>

</html>