<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>คำนวณค่า BMI</title>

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

label{
    display:block;
    margin-top:14px;
    font-weight:bold;
}

input{
    width:100%;
    padding:9px;
    margin-top:6px;
    border:1px solid #c9b458;
    border-radius:6px;
    font-size:16px;
}

.btn{
    text-align:center;
    margin-top:26px;
}

button{
    padding:12px 26px;           
    margin:0 8px;
    font-size:20px;
    font-weight:bold;
    border:2px solid #c9a227;
    border-radius:10px;
    background:#ffe08a;
    color:#3a2f1c;
    cursor:pointer;
}
</style>

</head>
<body>

<div class="box">
    <h3>ประมวลผลดัชนีมวลกาย</h3>

    <form action="result_BMI.php" method="post">
        <label>ชื่อ - นามสกุล</label>
        <input type="text" name="fullname" required>

        <label>วันเกิด</label>
        <input type="date" name="birthday" required>

        <label>น้ำหนัก (กก.)</label>
        <input type="number" step="0.1" name="weight" required>

        <label>ส่วนสูง (ซม.)</label>
        <input type="number" name="height" required>

        <div class="btn">
            <button type="submit">Submit</button>
            <button type="reset">Clear</button>
        </div>
    </form>
</div>

</body>
</html>
