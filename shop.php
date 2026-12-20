<?php
session_start();
include "db.php";

// أي مستخدم مسجّل (admin أو enduser) يستطيع العرض
if (!isset($_SESSION["username"])) {
    header("Location: auth_page.php");
    exit;
}

$current_user = $_SESSION["username"];
$is_admin = ($_SESSION["role"] == "admin");

$stmt = $pdo->query("SELECT * FROM products ORDER BY product_id ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>منتجات المحل</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .top-bar { width: 80%; margin: 0 auto 20px auto; }
        table { width: 80%; margin: auto; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #2c3e50; color: #fff; }
        td img { width: 60px; height: 60px; object-fit: cover; }
    </style>
</head>
<body>
    <div class="top-bar">
        مرحباً: <strong><?php echo htmlspecialchars($current_user); ?></strong> |
        <?php if ($is_admin) { ?>
            <a href="control_panel.php">لوحة التحكم</a> |
        <?php } ?>
        <a href="auth_page.php?logout=1">تسجيل خروج</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>اسم المنتج</th>
                <th>سعر المنتج</th>
                <th>كوبون الخصم</th>
                <th>المبلغ المتبقي</th>
                <th>صورة المنتج</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($count > 0) {
                for ($i = 0; $i < $count; $i++) {
                    $p_img = $products[$i]["image_path"];
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($products[$i]["product_name"]); ?></td>
                    <td><?php echo htmlspecialchars($products[$i]["price"]); ?></td>
                    <td><?php echo htmlspecialchars($products[$i]["coupon"]); ?></td>
                    <td><?php echo htmlspecialchars($products[$i]["remaining"]); ?></td>
                    <td>
                        <?php if ($p_img != "") { ?>
                            <img src="<?php echo htmlspecialchars($p_img); ?>" alt="">
                        <?php } else { echo "-"; } ?>
                    </td>
                </tr>
            <?php } } else { ?>
                <tr><td colspan="5">لا توجد منتجات حالياً</td></tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
