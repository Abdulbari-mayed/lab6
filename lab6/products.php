<?php
session_start();
require "db.php";

if (($_SESSION['role'] ?? '') != "admin") {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة المنتجات</title>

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

.container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.product {
    width: 230px;
    background: white;
    padding: 15px;
    border-radius: 10px;
}

img {
    width: 100%;
    height: 150px;
    object-fit: contain;
}

p {
    background: #4169b1;
    color: white;
    padding: 10px;
}

a {
    text-decoration: none;
    display: inline-block;
    padding: 10px;
    margin: 5px;
}

.edit {
    background: yellow;
    color: black;
}

.delete {
    background: red;
    color: white;
}
</style>
</head>

<body>

<h2>إدارة المنتجات</h2>

<a href="dashboard.php">العودة إلى لوحة التحكم</a>
<a href="add.php">إضافة منتج جديد</a>

<div class="container">

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<div class="product">

    <img src="<?php echo htmlspecialchars($row['product_image']); ?>">

    <p>الاسم: <?php echo htmlspecialchars($row['product_name']); ?></p>

    <p>السعر: <?php echo $row['price']; ?></p>

    <p>الخصم: <?php echo $row['discount']; ?></p>

    <p>المتبقي: <?php echo $row['remaining']; ?></p>

    <a class="edit"
       href="edit.php?id=<?php echo $row['id']; ?>">
       تعديل
    </a>

    <a class="delete"
       href="delete.php?id=<?php echo $row['id']; ?>">
       حذف
    </a>

</div>

<?php } ?>

</div>

</body>
</html>