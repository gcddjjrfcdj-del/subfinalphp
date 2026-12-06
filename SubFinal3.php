<?php

$name = $_POST['username'];
$cardnum = $_POST['Cardnum'];
$expire = $_POST['Expire'];
$security = $_POST['Security'];
$pack = $_POST['package'];

if ($pack == "A")
{
    echo "ชื่อผู้ใช้งาน: " . $name . "<br>";
    echo "หมายเลขบัตรเครดิต: " . $cardnum . "<br>";
    echo "วันหมดอายุของบัตร: " . $expire . "<br>";
    echo "หมายเลขความปลอดภัย: " . $security . "<br>";
    echo "คุณได้ทำการซื้อ Beginner Pack<br>";
    echo "สิทธิพิเศษที่คุณได้รับ<br>";
    echo "- สามารถดู Livesteam ย้อนหลังได้<br>";
    echo "- ได้รับ sticker สำหรับสมาชิก<br>";
    echo "ระยะเวลาของ Package = 30 วัน<br>";
}
elseif ($pack == "B")
{
    echo "ชื่อผู้ใช้งาน: " . $name . "<br>";
    echo "หมายเลขบัตรเครดิต: " . $cardnum . "<br>";
    echo "วันหมดอายุของบัตร: " . $expire . "<br>";
    echo "หมายเลขความปลอดภัย: " . $security . "<br>";
    echo "คุณได้ทำการซื้อ Supporter Pack<br>";
    echo "สิทธิพิเศษที่คุณได้รับ<br>";
    echo "- สามารถดู Livesteam ย้อนหลังได้<br>";
    echo "- ได้รับ sticker สำหรับสมาชิก<br>";
    echo "- สามารถดูวิดีโอสำหรับ Supporter tier<br>";
    echo "ระยะเวลาของ Package = 30 วัน<br>";
}
elseif ($pack == "C")
{
    echo "ชื่อผู้ใช้งาน: " . $name . "<br>";
    echo "หมายเลขบัตรเครดิต: " . $cardnum . "<br>";
    echo "วันหมดอายุของบัตร: " . $expire . "<br>";
    echo "หมายเลขความปลอดภัย: " . $security . "<br>";
    echo "คุณได้ทำการซื้อ Bigfan Pack<br>";
    echo "สิทธิพิเศษที่คุณได้รับ<br>";
    echo "- สามารถดู Livesteam ย้อนหลังได้<br>";
    echo "- ได้รับ sticker สำหรับสมาชิก<br>";
    echo "- สามารถดูวิดีโอสำหรับ Supporter tier<br>";
    echo "- สามารถดูวิดีโอสำหรับ Bigfan tier<br>";
    echo "ระยะเวลาของ Package = 30 วัน<br>";
}
elseif ($pack == "D")
{
    echo "ชื่อผู้ใช้งาน: " . $name . "<br>";
    echo "หมายเลขบัตรเครดิต: " . $cardnum . "<br>";
    echo "วันหมดอายุของบัตร: " . $expire . "<br>";
    echo "หมายเลขความปลอดภัย: " . $security . "<br>";
    echo "คุณได้ทำการซื้อ Richman Pack<br>";
    echo "สิทธิพิเศษที่คุณได้รับ<br>";
    echo "- สามารถดู Livesteam ย้อนหลังได้<br>";
    echo "- ได้รับ sticker สำหรับสมาชิก<br>";
    echo "- สามารถดูวิดีโอสำหรับ Supporter tier<br>";
    echo "- สามารถดูวิดีโอสำหรับ Bigfan tier<br>";
    echo "- สามารถดูวิดีโอสำหรับ Richman tier<br>";
    echo "- ได้นำชื่อขึ้นจอ<br>";
    echo "ระยะเวลาของ Package = 30 วัน<br>";
}
elseif ($pack == "E")
{
    echo "ชื่อผู้ใช้งาน: " . $name . "<br>";
    echo "หมายเลขบัตรเครดิต: " . $cardnum . "<br>";
    echo "วันหมดอายุของบัตร: " . $expire . "<br>";
    echo "หมายเลขความปลอดภัย: " . $security . "<br>";
    echo "คุณได้ทำการซื้อ King Pack<br>";
    echo "สิทธิพิเศษที่คุณได้รับ<br>";
    echo "- สามารถดู Livesteam ย้อนหลังได้<br>";
    echo "- ได้รับ sticker สำหรับสมาชิก<br>";
    echo "- สามารถดูวิดีโอสำหรับ Supporter tier<br>";
    echo "- สามารถดูวิดีโอสำหรับ Bigfan tier<br>";
    echo "- สามารถดูวิดีโอสำหรับ Richman tier<br>";
    echo "- ได้นำชื่อขึ้นจอ<br>";
    echo "- King มา! ขอจับมือหน่อย!<br>";
    echo "ระยะเวลาของ Package = 150 วัน<br>";
}

?>

<a href="SubFinal2.php">กลับไปกรอกข้อมูลใหม่</a>