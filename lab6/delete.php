<?php
session_start();
require "db.php";

if (($_SESSION['role'] ?? '') != "admin") {
    header("Location: login.php");
    exit();
}

$id = (int) ($_GET['id'] ?? 0);

if (empty($_SESSION['delete_token'])) {
    $_SESSION['delete_token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['delete'])) {

    if (!hash_equals($_SESSION['delete_token'], $_POST['token'] ?? '')) {
        die("طلب غير صالح");
    }

    mysqli_query($conn,
        "DELETE FROM products WHERE id = $id");

    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>حذف المنتج</title>

<style>
body {
    background: #eee;
    font-family: Arial;
    text-align: center;
}

form {
    width: 350px;
    margin: 100px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
}

button, a {
    padding: 12px 25px;
    margin: 10px;
    border: none;
    color: white;
    text-decoration: none;
    cursor: pointer;
}

button {
    background: red;
}

a {
    background: green;
}
</style>
</head>

<body>

<form method="POST">

    <h2>تأكيد حذف المنتج</h2>

    <p>هل أنت متأكد من حذف هذا المنتج؟</p>

    <input type="hidden" name="token"
    value="<?php echo $_SESSION['delete_token']; ?>">

    <button type="submit" name="delete">حذف</button>

    <a href="products.php">إلغاء</a>

</form>

</body>
</html>