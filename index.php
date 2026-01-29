<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>الصفحة الرئيسية</title>
</head>
<body>

<h2>مرحبًا <?php echo $_SESSION['user']; ?></h2>

<a href="logout.php">تسجيل الخروج</a>

</body>
</html>
