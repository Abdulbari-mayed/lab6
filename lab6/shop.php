<?php
session_start();
require "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>منتجات المحل</title>

<style>
body {
    background: #eee;
    font-family: Arial;
    text-align: center;
}

h2 {
    background: #4169b1;
    color: white;
    padding: 20px;
}

table {
    width: 85%;
    margin: 30px auto;
    border-collapse: collapse;
    background: white;
}

th, td {
    border: 1px solid #aaa;
    padding: 15px;
}

th {
    background: #4169b1;
    color: white;
}

img {
    width: 80px;
    height: 80px;
    object-fit: contain;
}

a {
    display: inline-block;
    padding: 12px;
    background: #4169b1;
    color: white;
    text-decoration: none;
    margin: 10px;
}

.logout {
    background: red;
}
</style>
</head>

<body>

<h2>عرض منتجات المحل</h2>

<table>

<tr>
    <th>اسم المنتج</th>
    <th>سعر المنتج</th>
    <th>كوبون الخصم</th>
    <th>المبلغ المتبقي</th>
    <th>صورة المنتج</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['discount']; ?></td>
    <td><?php echo $row['remaining']; ?></td>
    <td>
        <img src="<?php echo htmlspecialchars($row['product_image']); ?>">
    </td>
</tr>

<?php } ?>

</table>

<?php if ($_SESSION['role'] == "admin") { ?>

<a href="dashboard.php">العودة إلى لوحة التحكم</a>

<?php } ?>

<a href="logout.php" class="logout">تسجيل الخروج</a>

</body>
</html>