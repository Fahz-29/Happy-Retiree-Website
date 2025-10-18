<?php
// กำหนดข้อมูลการเชื่อมต่อ MySQL
$servername = "localhost";  // ชื่อเซิร์ฟเวอร์
$username = "root";         // ชื่อผู้ใช้ MySQL
$password = "";             // รหัสผ่าน MySQL
$dbname = "HappyRetiree_DB";  // ชื่อฐานข้อมูลที่คุณสร้าง

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตรวจสอบว่ามีการส่งฟอร์มหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $firstname = $conn->real_escape_string($_POST['firstname']);
    $lastname = $conn->real_escape_string($_POST['lastname']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // เข้ารหัสรหัสผ่านด้วย Bcrypt
    $month = $_POST['month'];
    $day = $_POST['day'];
    $year = $_POST['year'];
    $birthdate = "$year-$month-$day"; // จัดรูปแบบวันที่ให้ตรงกับรูปแบบของ MySQL (YYYY-MM-DD)

    // สร้าง SQL เพื่อบันทึกข้อมูลลงในตาราง
    $sql = "INSERT INTO users (firstname, lastname, email, password, birthdate) 
            VALUES ('$firstname', '$lastname', '$email', '$password', '$birthdate')";

// ตรวจสอบว่า SQL ทำงานสำเร็จหรือไม่
if ($conn->query($sql) === TRUE) {
    // ถ้าลงทะเบียนสำเร็จ จะเปลี่ยนไปยังหน้าอื่น เช่น login.php
    header("Location: login.php"); // เปลี่ยนเส้นทางไปยังหน้า login.php
    exit(); // หยุดการทำงานของสคริปต์
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
}

// ปิดการเชื่อมต่อ
$conn->close();
?>




<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียน</title>
    <link rel="stylesheet" href="Register.css"> <!-- เชื่อมโยงกับไฟล์ CSS -->
</head>
<body>

    <a href="Login.php" class="icon-link">
        <img src="image/ลูกศรย้อนกลับ.png" alt="Icon" class="icon-img">
    </a>

    <div class="register-container">
        <div class="register-box">
            <img src="image/logo.png" alt="Logo" class="logo">
            <h1>REGISTER</h1>
            <form method="post" action="">

                <label for="firstname">FIRSTNAME</label>
                <input type="text" id="firstname" name="firstname" placeholder="Enter your firstname" required>

                <label for="lastname">LASTNAME</label>
                <input type="text" id="lastname" name="lastname" placeholder="Enter your lastname" required>

                <label for="email">EMAIL ADDRESS</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address" required>

                <label for="password">PASSWORD</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>

                <label for="birthdate">DATE OF BIRTH</label>
                <div class="dob-container">
                    <select name="month" id="month" required>
                        <option value="">MONTH</option>
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>
                    <select name="day" id="day" required>
                        <option value="">DAY</option>
                        <?php for ($i = 1; $i <= 31; $i++): ?>
                            <option value="<?= $i ?>"><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                    <select name="year" id="year" required>
                        <option value="">YEAR</option>
                        <?php for ($i = date("Y"); $i >= 1900; $i--): ?>
                            <option value="<?= $i ?>"><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <button type="submit" class="register-btn">Register</button>
            </form>
        </div>
    </div>
</body>
</html>
