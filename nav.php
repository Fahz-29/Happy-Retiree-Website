<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Bar</title>
    <link rel="stylesheet" href="nav.css">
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


