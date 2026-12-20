<?php
session_start();
require "db.php";

if (($_SESSION['role'] ?? '') != "admin") {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['save'])) {

    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    if ($username == "" or !in_array($role, ['admin', 'enduser'])) {
        die("تحقق من البيانات");
    }

    $sql = "INSERT INTO users (username, password, role)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sss", $username, $password, $role
    );

    try {
        mysqli_stmt_execute($stmt);
        $message = "تم إنشاء الحساب بنجاح";
    } catch (mysqli_sql_exception $e) {
        $message = "تعذر إنشاء الحساب، تحقق من اسم المستخدم";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة المستخدمين</title>

<style>
body {
    background: #eee;
    font-family: Arial;
}

form {
    width: 350px;
    margin: 80px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
}

h2 {
    background: #4169b1;
    color: white;
    padding: 15px;
    text-align: center;
}

input, select, button {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    box-sizing: border-box;
}

button {
    background: green;
    color: white;
    border: none;
    cursor: pointer;
}
</style>

</head>
<body>

<form method="POST">

    <h2>إدارة المستخدمين</h2>

    <label>اسم المستخدم</label>
    <input type="text" name="username" required>

    <label>كلمة المرور</label>
    <input type="password" name="password" required>

    <label>نوع الحساب</label>

    <select name="role">
        <option value="admin">admin</option>
        <option value="enduser">enduser</option>
    </select>

    <button type="submit" name="save">حفظ</button>

    <p><?php echo $message; ?></p>

    <a href="dashboard.php">العودة إلى لوحة التحكم</a>

</form>

</body>
</html>