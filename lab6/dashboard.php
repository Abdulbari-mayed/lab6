<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>

    <style>
        body {
            background: #eee;
            font-family: Arial;
        }

        .dashboard {
            width: 350px;
            margin: 80px auto;
            background: white;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            background: #222;
            color: white;
            padding: 25px;
        }

        a {
            display: block;
            background: #4169b1;
            color: white;
            padding: 15px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 5px;
        }

        .logout {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="dashboard">

    <h2>لوحة التحكم</h2>

    <a href="add.php">إضافة منتج</a>

    <a href="users.php">إدارة المستخدمين</a>

    <a href="products.php">إدارة المنتجات</a>

    <a href="shop.php">عرض منتجات المحل</a>

    <a href="logout.php" class="logout">
        تسجيل الخروج
    </a>

</div>

</body>
</html>