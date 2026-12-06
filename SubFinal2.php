<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบสมัครแพคเกจสตรีมมิ่ง YingYai Entertainment</title>
</head>
<body>

<h2>ระบบสมัครแพคเกจสตรีมมิ่ง YingYai Entertainment</h2>

<form action="SubFinal3.php" method="post">

<h2>เลือกแพ็คเกจที่ต้องการ</h2>
<select name="package">
            <option value="">-</option>
            <option value="A">1 <"Beginner Pack 25 บาท"></option>
            <option value="B">2 <"Supporter Pack 50 บาท"></option>
            <option value="C">3 <"Bigfan Pack 200 บาท"></option>
            <option value="D">4 <"Richman Pack 600 บาท"></option>
            <option value="E">5 <"King Pack 1,500 บาท"></option></select><br>

<h2>การชำระเงิน</h2>

ชื่อผู็ใช้งาน <br>
<input type="text" name="username" required>
<br><br>

หมายเลขบัตรเครดิต<br>
<input type="text" name="Cardnum" required>

<br><br>

วันหมดอายุของบัตร<br>
<input type="text" name="Expire" required>

<br><br>

หมายเลขความปลอดภัย<br>
<input type="text" name="Security" required>

<br><br>

<input type="submit" value="ทำการซื้อ">
<input type="reset" value="เคลียข้อมูล">

</form>

</body>
</html>