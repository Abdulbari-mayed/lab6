<?php
$conn = mysqli_connect("localhost", "root", "", "lab6");

if (!$conn) {
    die("Connection Failed");
}

mysqli_set_charset($conn, "utf8mb4");
?>