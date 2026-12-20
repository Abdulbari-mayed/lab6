<?php
session_start();
require "db.php";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == "admin") {
            header("Location: dashboard.php");
        } else {
            header("Location: shop.php");
        }
        exit();
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body {
            background: #eee;
            font-family: Arial;
        }
        form {
            width: 300px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            box-sizing: border-box;
        }
        button {
            background: #4169b1;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<form method="POST">
    <h2>تسجيل الدخول</h2>

    <input type="text" name="username"
           placeholder="اسم المستخدم" required>

    <input type="password" name="password"
           placeholder="كلمة المرور" required>

    <button type="submit" name="login">
        تسجيل الدخول
    </button>

    <p style="color:red"><?php echo $error; ?></p>
</form>

</body>
</html>