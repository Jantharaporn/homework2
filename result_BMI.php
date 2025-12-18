<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ผลการคำนวณค่า BMI</title>

<style>
body{
    font-family: Tahoma, sans-serif;
    background:#fff9e6;          
    color:#3a2f1c;               
}

.box{
    width:420px;
    margin:50px auto;
    background:#ffffff;
    border:2px solid #f2c94c;    
    border-radius:14px;
    padding:24px;
}

h3{
    text-align:center;
    background:#fff2cc;          
    color:#5a4600;
    padding:12px;
    margin:-24px -24px 24px -24px;
    border-radius:12px 12px 0 0;
    border-bottom:2px solid #f2c94c;
    font-weight:bold;
}

.result{
    margin-bottom:14px;
    font-weight:bold;
}

.center{
    text-align:center;
    margin-top:28px;
}

a{
    display:inline-block;
    padding:14px 35px;         
    font-size:20px;
    font-weight:bold;
    border:2px solid #c9a227;
    border-radius:12px;
    background:#ffe08a;
    color:#3a2f1c;
    text-decoration:none;
}
</style>

</head>
<body>

<?php
function calBMI($w,$h){
    $h = $h/100;
    return $w/($h*$h);
}

function bmiText($bmi){
    if($bmi<18.5) return "น้ำหนักน้อย / ผอม";
    elseif($bmi<23) return "ปกติ";
    elseif($bmi<25) return "ท้วม";
    elseif($bmi<30) return "อ้วน";
    else return "อ้วนมาก";
}

function bmiAdvice($bmi){
    if($bmi<18.5)
        return "ควรรับประทานอาหารให้ครบ 5 หมู่ และเพิ่มพลังงาน";
    elseif($bmi<23)
        return "สุขภาพดี ควรรักษาพฤติกรรมนี้ไว้ รักษาสุขภาพ และออกกำลังกายให้คงที่";
    elseif($bmi<25)
        return "ควรควบคุมอาหารและออกกำลังกาย";
    elseif($bmi<30)
        return "ควรลดน้ำหนักอย่างจริงจัง";
    else
        return "ควรปรึกษาแพทย์หรือผู้เชี่ยวชาญ";
}

$fullname=$_POST['fullname'];
$birthday=$_POST['birthday'];
$weight=$_POST['weight'];
$height=$_POST['height'];

$birth=new DateTime($birthday);
$today=new DateTime();
$age=$today->diff($birth)->y;

$bmi=calBMI($weight,$height);
?>

<div class="box">
    <h3>ผลการคำนวณ</h3>

    <div class="result">ชื่อ - นามสกุล : <?= $fullname ?></div>
    <div class="result">วันเกิด : <?= $birthday ?></div>
    <div class="result">อายุ : <?= $age ?> ปี</div>
    <div class="result">น้ำหนัก : <?= $weight ?> กก.</div>
    <div class="result">ส่วนสูง : <?= $height ?> ซม.</div>
    <div class="result">ค่า BMI : <?= number_format($bmi,2) ?></div>
    <div class="result">แปลผล BMI : <?= bmiText($bmi) ?></div>
    <div class="result">คำแนะนำ : <?= bmiAdvice($bmi) ?></div>

    <div class="center">
        <a href="form_BMI.php">กลับหน้าหลัก</a>
    </div>
</div>

</body>
</html>
