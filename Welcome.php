<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Retiree</title>
    <link rel="stylesheet" href="welcome.css"> <!-- ลิงก์ไปยังไฟล์ CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400&display=swap" rel="stylesheet">

    <style>


        /* สไตล์สำหรับดรอปดาวน์ */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .content-section {
            display: flex; /* ใช้ Flexbox เพื่อจัดเรียงภาพและข้อความ */
            align-items: center; /* จัดให้อยู่กลางแนวตั้ง */
            justify-content: space-between; /* มีระยะห่างระหว่างภาพและข้อความ */
            padding: 20px; /* เพิ่มระยะห่างรอบ ๆ */
            background-color: #f9f9f9; /* สีพื้นหลัง */
        }

        .image-container {
            flex: 1; /* ทำให้กล่องภาพขยายตัว */
            margin-right: 20px; /* เพิ่มระยะห่างด้านขวา */
        }

        .image-container img {
            width: 100%; /* ทำให้ภาพเต็มความกว้างของกล่อง */
            height: auto; /* รักษาสัดส่วนภาพ */
        }

        .text-container {
            flex: 1; /* ทำให้กล่องข้อความขยายตัว */
            padding: 20px; /* เพิ่มระยะห่างภายใน */
            border: 1px solid #ccc; /* กรอบรอบกล่องข้อความ */
            border-radius: 8px; /* มุมโค้ง */
        }

        .additional-content {
            margin-top: 10px; /* ลดระยะห่างจากส่วนข้างบน */
            padding: 20px; /* เพิ่มระยะห่างภายใน */
            background-color: #ffffff; /* สีพื้นหลังสำหรับเนื้อหาเพิ่มเติม */
            border-radius: 8px; /* มุมโค้ง */
        }

        .welcome-message {
            margin-top: 10px; /* ลดระยะห่างจากด้านบน */
            padding: 10px; /* เพิ่มระยะห่างภายใน */
            text-align: center; /* จัดข้อความให้ตรงกลาง */
            font-size: 1.2em; /* ขนาดฟอนต์ */
            background-color: #ffffff; /* สีพื้นหลังสำหรับข้อความต้อนรับ */
            border-radius: 8px; /* มุมโค้ง */
        }

        .full-text {
            margin-top: 10px; /* ลดระยะห่างจากด้านบน */
            padding: 20px; /* เพิ่มระยะห่างภายใน */
            background-color: #ffffff; /* สีพื้นหลังสำหรับข้อความ */
            border-radius: 8px; /* มุมโค้ง */
            text-align: left; /* จัดข้อความไปทางซ้าย */
            line-height: 1.5; /* เพิ่มระยะห่างระหว่างบรรทัด */
        }
    </style>
</head>
<body>
    <!-- ส่วนหัวของหน้าเว็บ -->
    <?php
include 'nav.php'; // เรยี กใชส้ ว่ นหัว
?>
    <!-- ส่วน Hero Section -->
    <section class="hero-section">
        <img src="image/รูป 1.png" alt="Happy Retiree" class="hero-image"> <!-- เปลี่ยนรูปภาพที่นี่ -->
        <div class="hero-text">HAPPY RETIREE</div>
    </section>

    <!-- ส่วนของเนื้อหา -->
    <section class="content-section">
        <div class="image-container">
            <img src="image/รูป 2.jpg" alt="Happy Retiree"> <!-- ใช้ภาพที่คุณอัปโหลด -->
        </div>
        <div class="text-container">
            <h2>ทำไมต้อง happy retiree</h2>
            <p>HAPPY RETIREE เป็นมากกว่าแค่ระบบการดูแลแต่เราคือเพื่อนคู่คิดที่มุ่งมั่นจะช่วยให้ชีวิตของผู้สูงอายุมีความสุขและสุขภาพดีตลอดไป</p>
        </div>
    </section>

    <!-- ข้อความต้อนรับ -->
    <div class="welcome-message">
        ยินดีต้อนรับสู่ "HAPPY RETIREE"
    </div>

    <!-- ข้อความรายละเอียด -->
    <div class="full-text">
        แพลตฟอร์มที่ออกแบบมาเพื่อเพิ่มคุณภาพชีวิตของผู้สูงอายุ ด้วยเทคโนโลยีที่ทันสมัยและบริการที่เอาใจใส่ เรามุ่งมั่นที่จะให้การดูแลที่ดีที่สุดแก่ผู้สูงอายุ เพื่อให้พวกเขาสามารถมีชีวิตที่สุขภาพดีและมีความสุขในทุกๆ วัน
    </div>

    <footer>
        <p>© 2024 Happy Retiree. สงวนลิขสิทธิ์.</p>
    </footer>
</body>
</html>
