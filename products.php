<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["role"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

// الحذف (عبر POST وليس رابط GET)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $del_id = (int)$_POST["delete_id"];

    $imgStmt = $pdo->prepare("SELECT image_path FROM products WHERE product_id = ?");
    $imgStmt->execute([$del_id]);
    $img = $imgStmt->fetch(PDO::FETCH_ASSOC);
    if ($img && $img["image_path"] != "" && file_exists($img["image_path"])) {
        unlink($img["image_path"]);
    }

    $del = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
    $del->execute([$del_id]);
    header("Location: products.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY product_id ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة المنتجات</title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .top-bar { width: 90%; margin: 0 auto 20px auto; }
        .grid { width: 90%; margin: auto; display: flex; flex-wrap: wrap; gap: 15px; }
        .card { width: 220px; background: #fff; border: 1px solid #ccc; padding: 12px; text-align: center; }
        .card img { width: 100px; height: 100px; object-fit: cover; border: 1px solid #ccc; }
        .card .row { background: #3c6fd1; color: #fff; padding: 6px; margin-top: 5px; }
        .card form { display: inline; }
        .btn-edit { background: #ffeb3b; color: #000; padding: 6px 12px; text-decoration: none; border: 1px solid #999; }
        .btn-del { background: #e53935; color: #fff; padding: 6px 12px; border: 1px solid #999; cursor: pointer; }
        .actions { margin-top: 10px; }
        .empty { text-align: center; }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="control_panel.php">لوحة التحكم</a> |
        <a href="product_form.php">+ إضافة منتج</a>
    </div>

    <div class="grid">
        <?php if ($count > 0) {
            for ($i = 0; $i < $count; $i++) {
                $p_id = $products[$i]["product_id"];
                $p_name = $products[$i]["product_name"];
                $p_price = $products[$i]["price"];
                $p_coupon = $products[$i]["coupon"];
                $p_remain = $products[$i]["remaining"];
                $p_img = $products[$i]["image_path"];
        ?>
            <div class="card">
                <?php if ($p_img != "") { ?>
                    <img src="<?php echo htmlspecialchars($p_img); ?>" alt="">
                <?php } else { ?>
                    <div>لا توجد صورة</div>
                <?php } ?>
                <div class="row">الاسم: <?php echo htmlspecialchars($p_name); ?></div>
                <div class="row">السعر: <?php echo htmlspecialchars($p_price); ?></div>
                <div class="row">الكوبون: <?php echo htmlspecialchars($p_coupon); ?></div>
                <div class="row">المتبقي: <?php echo htmlspecialchars($p_remain); ?></div>

                <div class="actions">
                    <a class="btn-edit" href="product_form.php?edit_id=<?php echo (int)$p_id; ?>">تعديل</a>
                    <form method="POST" action="products.php" onsubmit="return confirm('هل تريد حذف المنتج؟');">
                        <input type="hidden" name="delete_id" value="<?php echo (int)$p_id; ?>">
                        <button type="submit" class="btn-del">حذف</button>
                    </form>
                </div>
            </div>
        <?php } } else { ?>
            <div class="empty">لا توجد منتجات حالياً</div>
        <?php } ?>
    </div>
</body>
</html>
