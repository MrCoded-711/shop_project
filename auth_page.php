<?php
session_start();
include "db.php";

if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: auth_page.php");
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username != "" && $password != "") {
        $loginStmt = $pdo->prepare("SELECT user_id, username, password, account_type FROM users WHERE username = ?");
        $loginStmt->execute([$username]);
        $userRow = $loginStmt->fetch(PDO::FETCH_ASSOC);

        if ($userRow && password_verify($password, $userRow["password"])) {
            $_SESSION["username"] = $userRow["username"];
            $_SESSION["role"] = $userRow["account_type"];

            if ($userRow["account_type"] == "admin") {
                header("Location: control_panel.php");   // المدير → لوحة التحكم
            } else {
                header("Location: shop.php");            // المستخدم العادي → عرض المنتجات فقط
            }
            exit;
        } else {
            $msg = "اسم المستخدم أو كلمة السر غير صحيحة";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body { background-color: #f5f7fa; margin: 50px; }
        .box { width: 420px; margin: auto; background: #fff; padding: 25px; border: 1px solid #ccc; text-align: center; }
        .box input { width: 85%; padding: 9px; margin: 8px 0; }
        .box button { padding: 9px 22px; margin-top: 12px; cursor: pointer; border: none; color: #fff; background-color: #2c3e50; }
        .msg { margin-top: 12px; color: #c5221f; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>تسجيل الدخول</h2>
        <form method="POST" action="auth_page.php">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر" required>
            <button type="submit">دخول</button>
        </form>

        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo htmlspecialchars($msg); ?></div>
        <?php } ?>
    </div>
</body>
</html>
