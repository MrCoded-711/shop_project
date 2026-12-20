<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["role"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

$msg = "";

// حذف مستخدم (لا يمكن للمدير حذف نفسه)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $del = $pdo->prepare("DELETE FROM users WHERE user_id = ? AND username != ?");
    $del->execute([(int)$_POST["delete_id"], $_SESSION["username"]]);
    header("Location: users.php");
    exit;
}

// إضافة مستخدم
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["new_username"])) {
    $new_user = $_POST["new_username"];
    $new_pass = $_POST["new_password"];
    $new_type = $_POST["account_type"];

    if ($new_user != "" && $new_pass != "" && ($new_type == "admin" || $new_type == "enduser")) {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
        $check->execute([$new_user]);

        if ($check->fetch(PDO::FETCH_ASSOC)) {
            $msg = "اسم المستخدم موجود مسبقاً";
        } else {
            $hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (username, password, account_type) VALUES (?, ?, ?)");
            $ins->execute([$new_user, $hash, $new_type]);
            header("Location: users.php");
            exit;
        }
    } else {
        $msg = "عبّئ كل الحقول";
    }
}

$stmt = $pdo->query("SELECT user_id, username, account_type FROM users ORDER BY user_id ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($users);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .box { width: 420px; margin: 0 auto 20px auto; background: #fff; padding: 20px; border: 1px solid #ccc; text-align: center; }
        .box input, .box select { width: 90%; padding: 8px; margin: 6px 0; }
        .box button { padding: 9px 22px; background-color: #137333; color: #fff; border: none; cursor: pointer; }
        .msg { margin-top: 10px; color: #c5221f; font-weight: bold; }
        table { width: 80%; margin: auto; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #2c3e50; color: #fff; }
        .btn-del { background: #e53935; color: #fff; border: none; padding: 5px 12px; cursor: pointer; }
        .top-bar { width: 80%; margin: 0 auto 15px auto; }
    </style>
</head>
<body>
    <div class="top-bar"><a href="control_panel.php">لوحة التحكم</a></div>

    <div class="box">
        <h3>إضافة مستخدم</h3>
        <form method="POST" action="users.php">
            <input type="text" name="new_username" placeholder="اسم المستخدم" required>
            <input type="password" name="new_password" placeholder="كلمة السر" required>
            <select name="account_type">
                <option value="enduser">enduser (عرض المنتجات فقط)</option>
                <option value="admin">admin (لوحة التحكم)</option>
            </select>
            <button type="submit">حفظ</button>
        </form>
        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo htmlspecialchars($msg); ?></div>
        <?php } ?>
    </div>

    <table>
        <thead>
            <tr><th>الرقم</th><th>اسم المستخدم</th><th>نوع الحساب</th><th>الإجراءات</th></tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < $count; $i++) {
                $u_id = $users[$i]["user_id"];
                $u_name = $users[$i]["username"];
                $u_type = $users[$i]["account_type"];
            ?>
                <tr>
                    <td><?php echo (int)$u_id; ?></td>
                    <td><?php echo htmlspecialchars($u_name); ?></td>
                    <td><?php echo htmlspecialchars($u_type); ?></td>
                    <td>
                        <?php if ($u_name != $_SESSION["username"]) { ?>
                            <form method="POST" action="users.php" onsubmit="return confirm('حذف هذا المستخدم؟');">
                                <input type="hidden" name="delete_id" value="<?php echo (int)$u_id; ?>">
                                <button type="submit" class="btn-del">حذف</button>
                            </form>
                        <?php } else { echo "(أنت)"; } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
