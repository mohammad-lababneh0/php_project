<?php
include "config/db.php";


include "config/db.php";

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$username', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "تم إنشاء الحساب بنجاح";
    } else {
        echo "حدث خطأ";
    }
}


?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>إنشاء حساب</title>
</head>
<body>

<h2>إنشاء حساب</h2>

<form method="POST">
    <input type="text" name="username" placeholder="اسم المستخدم" required><br><br>
    <input type="email" name="email" placeholder="البريد الإلكتروني" required><br><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br><br>
    <button type="submit" name="register">تسجيل</button>
</form>

</body>
</html>
