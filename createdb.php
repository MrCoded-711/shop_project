<?php
include "db.php";

// جدول المستخدمين (نوع الحساب: admin أو enduser)
$sqlUsersTable = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    account_type VARCHAR(20) NOT NULL
)";
$pdo->exec($sqlUsersTable);
echo "<p>تم إنشاء جدول users بنجاح.</p>";

// جدول المنتجات
$sqlProductsTable = "CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    coupon DECIMAL(10,2) NOT NULL DEFAULT 0,
    remaining INT NOT NULL DEFAULT 0,
    image_path VARCHAR(255) DEFAULT NULL
)";
$pdo->exec($sqlProductsTable);
echo "<p>تم إنشاء جدول products بنجاح.</p>";

// نضيف حساب المدير الأول (كلمة السر مشفرة)
$checkStmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
$checkStmt->execute(["admin"]);
$existingAdmin = $checkStmt->fetch(PDO::FETCH_ASSOC);

if (!$existingAdmin) {
    $hash = password_hash("admin123", PASSWORD_DEFAULT);
    $ins = $pdo->prepare("INSERT INTO users (username, password, account_type) VALUES (?, ?, ?)");
    $ins->execute(["admin", $hash, "admin"]);
    echo "<p>تم إضافة حساب المدير (admin / admin123)</p>";
}

echo '<br><a href="auth_page.php">الانتقال إلى صفحة تسجيل الدخول</a>';
