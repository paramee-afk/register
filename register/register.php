<?php
if (isset($_POST['submit'])) {

    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $course   = $_POST['course'];
    $type     = $_POST['type'];
    $food     = isset($_POST['food']) ? implode(", ", $_POST['food']) : "ไม่ระบุ";

    $data = "ชื่อ-นามสกุล: $fullname | ";
    $data .= "อีเมล: $email | ";
    $data .= "หัวข้ออบรม: $course | ";
    $data .= "อาหาร: $food | ";
    $data .= "รูปแบบ: $type\n";

    file_put_contents("register.txt", $data, FILE_APPEND);

    $success = true;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>โปรแกรมลงทะเบียนอบรม</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f8;
        }
        .container{
            width:600px;
            margin:40px auto;
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        h2{
            text-align:center;
            color:#2c3e50;
        }
        label{
            font-weight:bold;
        }
        input[type=text], input[type=email], select{
            width:100%;
            padding:8px;
            margin:6px 0 15px;
        }
        .group{
            margin-bottom:15px;
        }
        .btn{
            background:#3498db;
            color:#fff;
            padding:10px 20px;
            border:none;
            border-radius:5px;
            cursor:pointer;
            width:100%;
            font-size:16px;
        }
        .btn:hover{
            background:#2980b9;
        }
        .success{
            background:#d4edda;
            color:#155724;
            padding:10px;
            margin-bottom:15px;
            border-radius:5px;
            text-align:center;
        }
        .list{
            background:#f8f9fa;
            padding:15px;
            border-radius:5px;
            margin-top:20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>โปรแกรมลงทะเบียนอบรม</h2>

    <?php if(isset($success)) { ?>
        <div class="success">ลงทะเบียนเรียบร้อยแล้ว ✅</div>
    <?php } ?>

    <form method="post">
        <div class="group">
            <label>ชื่อ–นามสกุล</label>
            <input type="text" name="fullname" required>
        </div>

        <div class="group">
            <label>อีเมล</label>
            <input type="email" name="email" required>
        </div>

        <div class="group">
            <label>หัวข้ออบรม</label>
            <select name="course">
                <option>AI สำหรับงานสำนักงาน</option>
                <option>Excel สำหรับการทำงาน</option>
                <option>การเขียนเว็บด้วย PHP</option>
            </select>
        </div>

        <div class="group">
            <label>อาหารที่ต้องการ</label><br>
            <input type="checkbox" name="food[]" value="ปกติ"> ปกติ
            <input type="checkbox" name="food[]" value="มังสวิรัติ"> มังสวิรัติ
            <input type="checkbox" name="food[]" value="ฮาลาล"> ฮาลาล
        </div>

        <div class="group">
            <label>รูปแบบการเข้าร่วม</label><br>
            <input type="radio" name="type" value="Onsite" required> Onsite
            <input type="radio" name="type" value="Online"> Online
        </div>

        <input type="submit" name="submit" value="ลงทะเบียน" class="btn">
    </form>

    <div class="list">
        <h3>รายชื่อผู้ลงทะเบียน</h3>
        <?php
        if (file_exists("register.txt")) {
            echo nl2br(file_get_contents("register.txt"));
        } else {
            echo "ยังไม่มีข้อมูล";
        }
        ?>
    </div>
</div>

</body>
</html>
