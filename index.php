<?php
$prefix = "";
$firstname = "";
$lastname = "";
$fullname = "";

$prefixList = [
    "นาย", "นาง", "นางสาว", "เด็กชาย", "เด็กหญิง",
    "น.ส.", "ด.ช.", "ด.ญ.", "ร.ต.ต.", "ด.ต.", "มรว.", "ผศ.", "ดร."
];

if (isset($_POST['fullname'])) {
    $fullname = trim($_POST['fullname']);
    $parts = preg_split('/\s+/', $fullname);

    // ตรวจคำนำหน้า
    if (in_array($parts[0], $prefixList)) {
        $prefix = $parts[0];
        array_shift($parts);
    }

    // ชื่อ
    if (count($parts) > 0) {
        $firstname = array_shift($parts);
    }

    // นามสกุล (ที่เหลือทั้งหมด รวม space)
    if (count($parts) > 0) {
        $lastname = implode(" ", $parts);
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>โปรแกรมแยกชื่อ-สกุล</title>
<style>
body {
    font-family: Tahoma;
}
.container {
    width: 700px;
    margin: 40px auto;
}
label {
    display: inline-block;
    width: 100px;
}
input[type=text] {
    width: 400px;
    padding: 5px;
}
.result input {
    width: 300px;
}
button {
    padding: 6px 15px;
}
</style>
</head>
<body>

<div class="container">
    <h2>โปรแกรมแยกส่วนของชื่อ สกุล</h2>

    <form method="post">
        <label>ชื่อสกุลแบบเต็ม</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($fullname) ?>">
        <button type="submit">แยกชื่อ-สกุล</button>
    </form>

    <br><br>

    <div class="result">
        <p>
            <label>คำนำหน้า</label>
            <input type="text" value="<?= htmlspecialchars($prefix) ?>" readonly>
        </p>
        <p>
            <label>ชื่อ</label>
            <input type="text" value="<?= htmlspecialchars($firstname) ?>" readonly>
        </p>
        <p>
            <label>สกุล</label>
            <input type="text" value="<?= htmlspecialchars($lastname) ?>" readonly>
        </p>
    </div>
</div>

</body>
</html>
