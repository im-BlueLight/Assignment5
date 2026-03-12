<header>
    <h1>ระบบลงทะเบียนเรียน</h1>
</header>
<nav>
    <a href="/">Home</a>
    

    <?php if (isset($_SESSION['student_id'])) { ?>
    <a href="/std_info">ข้อมูลนักเรียน</a>
    <a href="/courses">รายวิชา</a>
    <a href="/logout">logout</a>

    <?php } else { ?> 
    <a href="/login">login</a>
    <?php } ?>
</nav>