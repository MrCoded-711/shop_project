<?php
session_start();
include "db.php";

// حارس الصفحة: للمدير فقط
if (!isset($_SESSION["username"]) || $_SESSION["role"] != "admin") {
    header("Location: auth_page.php");
    exit;
}
$current_user = $_SESSION["username"];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .panel { width: 300px; margin: 40px auto; background: #fff; border: 1px solid #ccc; }
        .panel h2 { background: #000; color: #fff; margin: 0; padding: 40px 10px; text-align: center; }
        .panel a { display: block; padding: 12px; text-align: center; text-decoration: none; color: #fff; background-color: #3c6fd1; border-bottom: 1px solid #fff; }
        .panel a.logout { background-color: #2c3e50; color: #ffeb3b; font-weight: bold; }
        .hello { text-align: center; }
    </style>
</head>
<body>
    <div class="hello">مرحباً: <strong><?php echo htmlspecialchars($current_user); ?></strong></div>

    <div class="panel">
        <h2>لوحة التحكم</h2>
        <a href="product_form.php">إضافة منتج</a>
        <a href="users.php">إدارة المستخدمين</a>
        <a href="products.php">عرض وتعديل المنتجات</a>
        <a href="shop.php">عرض منتجات المحل</a>
        <a class="logout" href="auth_page.php?logout=1">تسجيل خروج</a>
    </div>
</body>
</html>
