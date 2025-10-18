<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตารางกิจกรรม - Happy Retiree</title>
    <link rel="stylesheet" href="activity.css"> <!-- ลิงก์ไปยังไฟล์ CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #E6F4E0;
            font-family: 'Sarabun', sans-serif;
        }
        .container {
            margin-top: 20px;
        }
        .schedule-table {
            background-color: #DFFFD8;
            padding: 20px;
            border-radius: 8px;
        }
        .schedule-header {
            background-color: #A8E6CF;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .schedule-title {
            font-size: 24px;
            font-weight: bold;
        }
        .table {
            margin-top: 10px;
        }
        .dropdown {
            float: right;
        }
        .navbar {
            background-color: #C8E6C9;
        }
        .nav-item a {
            color: #000;
            margin-right: 15px;
        }
        .nav-item a:hover {
            color: #4CAF50;
        }

    </style>
</head>
<body>

    <!-- ส่วนหัวของเว็บไซต์ -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="welcome.php">
                <img src="image/Logo.png" alt="โลโก้ Happy Retiree"> <!-- เปลี่ยนรูปโลโก้ที่นี่ -->
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">จัดการตารางกิจกรรม</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">ติดตามสุขภาพ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">คำแนะนำด้านสุขภาพ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">เกี่ยวกับเรา</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">ติดต่อเรา</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <img src="image/Profile.png" alt="ไอคอนโปรไฟล์" class="profile-icon">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- เนื้อหา -->
    <div class="container">
        <div class="schedule-header">
            <div class="row">
                <div class="col-md-8">
                    <h2 class="schedule-title">ตารางกิจกรรม</h2>
                </div>
                <div class="col-md-4 text-end">
                    <div class="dropdown">
                        <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            วันนี้
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item" href="#">วันนี้</a></li>
                            <li><a class="dropdown-item" href="#">พรุ่งนี้</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="schedule-table">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">เวลา</th>
                        <th scope="col">กิจกรรม</th>
                        <th scope="col">รายละเอียด</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>06:30 - 07:00</td>
                        <td>ตื่นนอนและทำธุระส่วนตัว</td>
                        <td>ผู้ดูแลให้การช่วยเหลือเรื่องการตื่นนอนและธุระส่วนตัวหากจำเป็น</td>
                    </tr>
                    <tr>
                        <td>07:00 - 07:30</td>
                        <td>ยืดเส้นยืดสายตอนเช้า</td>
                        <td>ทำโยคะเบา ๆ หรือการออกกำลังกายที่เหมาะกับผู้สูงอายุ</td>
                    </tr>
                    <tr>
                        <td>07:30 - 08:00</td>
                        <td>รับประทานอาหารเช้า</td>
                        <td>อาหารเช้าที่เหมาะสมกับสุขภาพ (เช่น โจ๊ก ซุปข้าวโพด)</td>
                    </tr>
                    <tr>
                        <td>08:00 - 09:00</td>
                        <td>เดินเล่นรอบสวน</td>
                        <td>ส่งเสริมการเดินเพื่อกระตุ้นการทำงานของระบบหัวใจ</td>
                    </tr>
                    <tr>
                        <td>09:00 - 10:00</td>
                        <td>กิจกรรมกลุ่ม (ฝึกสมอง)</td>
                        <td>เกมกระดาน ฝึกความจำ เล่นปริศนา หรือการคุยเสริมพัฒนาการ</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
