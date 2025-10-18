<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Bar</title>
    <link rel="stylesheet" href="aboutme.css">
</head>
<body>
    <?php
include 'nav.php'; // เรยี กใชส้ ว่ นหัว
?>


    <section class="about-section">
        <div class="header-banner">
            <h1>เกี่ยวกับเรา</h1>
        </div>

        <div class="about-content">
            <img src="image/Logo.png" alt="Happy Retiree Logo" class="about-logo">
            <p>
                “ระบบดูแลผู้สูงอายุ (สุขใจวัยเกษียณ)” ถูกพัฒนาขึ้นมาเพื่อเป็นเครื่องมือช่วยในการดูแลและติดตามสภาพ
                สุขภาพของผู้สูงอายุ โดยระบบจะเพิ่มประสิทธิภาพในการทำงานของผู้ดูแลผู้สูงอายุผ่านการบันทึกข้อมูล
                การแจ้งเตือน และการตรวจสอบสถานะสุขภาพแบบเรียลไทม์ นอกจากนี้ยังช่วยลดค่าใช้จ่ายในการจัดการข้อมูล
                และช่วยเพิ่มความพึงพอใจให้กับผู้สูงอายุและครอบครัวที่สามารถติดตามและตรวจสอบข้อมูลต่าง ๆ ได้สะดวกมากขึ้น
            </p>
        </div>
    </section>

 <!-- เริ่มต้นส่วนของ footer -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-left">
            <img src="image/logo.png" alt="Happy Retiree Logo" class="footer-logo">
            <div class="footer-left-text">
                <h3>HAPPY RETIREE</h3>
                <p>(สุขใจวัยเกษียณ)</p>
            </div>
        </div>

        <div class="footer-center">
            <h3>ติดต่อเรา</h3>
            <p>โทร: 02-9191-2489</p>
            <p>Email: contact@happyretiree.com</p>
        </div>

        <div class="footer-right">
            <h3>ติดตามเราได้ที่</h3>
            <div class="social-icons">
                <a href="your-facebook-url"><img src="image/facebook.png"></a>
                <a href="your-instagram-url"><img src="image/instragram.png"></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; Copyright 2024 By Happy Retiree</p>
    </div>
</footer>
<!-- สิ้นสุดส่วนของ footer -->


</body>
</html>