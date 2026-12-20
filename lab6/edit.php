<?php
session_start();
require "db.php";

if (($_SESSION['role'] ?? '') != "admin") {
    header("Location: login.php");
    exit();
}

$id = (int) ($_GET['id'] ?? 0);

$result = mysqli_query($conn,
    "SELECT * FROM products WHERE id = $id");

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("المنتج غير موجود");
}

$message = "";

if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $price = (float) $_POST['price'];
    $discount = (float) $_POST['discount'];
    $remaining = $price - $discount;
    $image = $row['product_image'];

    if ($name == "" or $price < 0 or $discount < 0 or $discount > $price) {
        die("تحقق من بيانات المنتج");
    }

    if ($_FILES['image']['error'] != UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['image'];

        $types = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if ($file['error'] != UPLOAD_ERR_OK) {
            die("تعذر رفع الصورة");
        }

        $type = mime_content_type($file['tmp_name']);

        if (!isset($types[$type])) {
            die("اختر صورة صحيحة");
        }

        $image = "uploads/" . uniqid() . "." . $types[$type];

        if (!move_uploaded_file($file['tmp_name'], $image)) {
            die("تعذر حفظ الصورة");
        }
    }

    $sql = "UPDATE products SET
        product_name = ?,
        price = ?,
        discount = ?,
        remaining = ?,
        product_image = ?
        WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sdddsi",
        $name, $price, $discount,
        $remaining, $image, $id
    );

    mysqli_stmt_execute($stmt);

    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تعديل المنتج</title>

<style>
body {
    background: #eee;
    font-family: Arial;
}

form {
    width: 350px;
    margin: 40px auto;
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

input, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    box-sizing: border-box;
}

img {
    width: 100px;
    display: block;
    margin: auto;
}

button {
    background: green;
    color: white;
    border: none;
    cursor: pointer;
}
</style>

<script>
function calculate() {
    let price = Number(document.getElementById("price").value);
    let discount = Number(document.getElementById("discount").value);

    document.getElementById("remaining").value =
        (price - discount).toFixed(2);
}
</script>

</head>
<body>

<form method="POST" enctype="multipart/form-data">

<h2>تعديل المنتج</h2>

<label>اسم المنتج</label>
<input type="text" name="name"
value="<?php echo htmlspecialchars($row['product_name']); ?>" required>

<label>سعر المنتج</label>
<input type="number" name="price" id="price"
min="0" step="0.01" oninput="calculate()"
value="<?php echo $row['price']; ?>" required>

<label>كوبون الخصم</label>
<input type="number" name="discount" id="discount"
min="0" step="0.01" oninput="calculate()"
value="<?php echo $row['discount']; ?>" required>

<label>المبلغ المتبقي</label>
<input type="number" id="remaining"
value="<?php echo $row['remaining']; ?>" readonly>

<label>صورة المنتج الحالية</label>

<img src="<?php echo htmlspecialchars($row['product_image']); ?>">

<input type="file" name="image" accept="image/*">

<button type="submit" name="update">تحديث</button>

<a href="products.php">العودة إلى المنتجات</a>

</form>

</body>
</html>