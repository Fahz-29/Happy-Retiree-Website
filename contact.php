<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Bar</title>
    <link rel="stylesheet" href="contact.css">
</head>
<body>
    <nav class="navbar">
    <div class="logo">
    <a href="index.php">
        <img src="image/logo.png" alt="Happy Retiree Logo">
    </a>
    <span>Happy Retiree</span>
</div>

        <ul class="nav-links">
            <li>
                <a href="#">จัดการตารางกิจกรรม</a>
                <ul class="dropdown">
                    <li><a href="add_delete.php">เพิ่ม/ลบ/แก้ไขแผนกิจกรรม</a></li>
                    <li><a href="notification.php">กำหนดการแจ้งเตือนกิจกรรม</a></li>
                </ul>
            </li>
            <li>
                <a href="#">ติดตามสุขภาพ</a>
                <ul class="dropdown">
                    <li><a href="graph.php">กราฟข้อมูลสุขภาพ(ความดัน,น้ำตาลในเลือด,อัตราการเต้นหัวใจ)</a></li>
                    <li><a href="histrory">ประวัติการบันทึกข้อมูลสุขภาพย้อนหลัง</a></li>
                </ul>
            </li>
            <li>
                <a href="#">คำแนะนำด้านสุขภาพ</a>
                <ul class="dropdown">
                    <li><a href="nutrition.php">คำแนะนำด้านโภชนาการ</a></li>
                    <li><a href="exercise.php">คำแนะนำการออกกำลังกาย</a></li>
                </ul>
            </li>
            <li><a href="about.php">เกี่ยวกับเรา</a></li>
            <li><a href="contact.php">ติดต่อเรา</a></li>
        </ul>
        
        <div class="user-profile">
    <a href="view_profile.php" id="profileIcon">
        <img src="image/Profile.png" alt="User Icon">
    </a>
</div>
        <div class="Setting">
        <a href="#" id="settingIcon">
            <img src="image/Setting.png" alt="User Icon">
            <ul class="dropdown">
        <li><a href="setting.php">Setting</a></li>
        <li><a href="view_profile.php">View Profile</a></li>
        <li><a href="login.php">Logout</a></li>
        </div>
    </nav>
</body>
</html>




<section class="about-section">
    <div class="header-banner">
        <h1>ติดต่อเรา</h1>
    </div>

    <section class="about-content">
    <div class="section-left">
        <div class="logo">
            <img src="image/logo.png" alt="Happy Retiree Logo">
            <h1>HAPPY RETIREE</h1>
            <p>(สุขใจวัยเกษียณ)</p>
        </div>
        <div class="contact-info">
    <p><img src="image/Location.png" alt="location icon" > มหาวิทยาลัยราชภัฏสวนสุนันทา, เลขที่ 1 ถนนอู่ทองนอก เขตดุสิต กรุงเทพมหานคร 10300</p>
    <p><img src="image/Mail.png" alt="email icon" > contact@happyretiree.com</p>
    <p><img src="image/Phone.png" alt="phone icon" > 02-9191-2489</p>
</div>

        <div class="social-icons">
            <a href="your-facebook-url"><img src="image/FB.png" alt="Facebook"></a>
            <a href="your-instagram-url"><img src="image/IG.png" alt="Instagram"></a>
        </div>
    </div>

    <div class="section-right">
        <img src="image/01.jpeg" alt="Elder person with care" style="width: 400px; height: auto;">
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