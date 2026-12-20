<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["role"] != "admin") {
    header("Location: auth_page.php");
    exit;
}

$edit_id = "";
$product_name = "";
$price = "";
$coupon = "";
$remaining = "";
$current_image = "";
$is_edit = false;
$msg = "";

// عند التعديل: نملأ الفورم ببيانات المنتج
if (isset($_GET["edit_id"])) {
    $stmtEdit = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmtEdit->execute([(int)$_GET["edit_id"]]);
    $rowEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

    if ($rowEdit) {
        $is_edit = true;
        $edit_id = $rowEdit["product_id"];
        $product_name = $rowEdit["product_name"];
        $price = $rowEdit["price"];
        $coupon = $rowEdit["coupon"];
        $remaining = $rowEdit["remaining"];
        $current_image = $rowEdit["image_path"];
    }
}

// عند إرسال الفورم: إضافة أو تحديث
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name_val = $_POST["product_name"];
    $price_val = $_POST["price"];
    $coupon_val = $_POST["coupon"];
    $remain_val = $_POST["remaining"];
    $id_val = isset($_POST["edit_id"]) ? $_POST["edit_id"] : "";

    if ($name_val != "" && is_numeric($price_val) && is_numeric($coupon_val) && is_numeric($remain_val)) {

        // رفع الصورة (اختياري)
        $new_image = "";
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
            $allowed = ["jpg", "jpeg", "png", "gif", "webp"];
            if (in_array($ext, $allowed)) {
                if (!is_dir("uploads")) {
                    mkdir("uploads");
                }
                $file_name = uniqid("p_") . "." . $ext;
                if (move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $file_name)) {
                    $new_image = "uploads/" . $file_name;
                }
            } else {
                $msg = "نوع الصورة غير مسموح (jpg, png, gif, webp فقط)";
            }
        }

        if ($msg == "") {
            if ($id_val != "") {
                // تحديث
                $oldStmt = $pdo->prepare("SELECT image_path FROM products WHERE product_id = ?");
                $oldStmt->execute([(int)$id_val]);
                $old = $oldStmt->fetch(PDO::FETCH_ASSOC);

                if ($new_image != "") {
                    $upd = $pdo->prepare("UPDATE products SET product_name=?, price=?, coupon=?, remaining=?, image_path=? WHERE product_id=?");
                    $upd->execute([$name_val, $price_val, $coupon_val, $remain_val, $new_image, (int)$id_val]);
                    if ($old && $old["image_path"] != "" && file_exists($old["image_path"])) {
                        unlink($old["image_path"]);   // نحذف الصورة القديمة
                    }
                } else {
                    $upd = $pdo->prepare("UPDATE products SET product_name=?, price=?, coupon=?, remaining=? WHERE product_id=?");
                    $upd->execute([$name_val, $price_val, $coupon_val, $remain_val, (int)$id_val]);
                }
                header("Location: products.php");
                exit;
            } else {
                // إضافة
                $ins = $pdo->prepare("INSERT INTO products (product_name, price, coupon, remaining, image_path) VALUES (?, ?, ?, ?, ?)");
                $ins->execute([$name_val, $price_val, $coupon_val, $remain_val, $new_image]);
                header("Location: products.php");
                exit;
            }
        }
    } else {
        $msg = "تأكد من تعبئة الحقول بقيم صحيحة";
    }

    // في حال وجود خطأ نعيد عرض القيم التي كتبها المستخدم
    $edit_id = $id_val;
    $is_edit = ($id_val != "");
    $product_name = $name_val;
    $price = $price_val;
    $coupon = $coupon_val;
    $remaining = $remain_val;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $is_edit ? "تعديل منتج" : "إضافة منتج"; ?></title>
    <style>
        body { background-color: #f5f7fa; margin: 30px; }
        .box { width: 420px; margin: 0 auto; background: #fff; padding: 20px; border: 1px solid #ccc; }
        .box label { display: block; margin-top: 10px; font-weight: bold; }
        .box input[type=text], .box input[type=number], .box input[type=file] { width: 95%; padding: 8px; margin-top: 4px; }
        .box button { margin-top: 15px; padding: 9px 22px; background-color: #137333; color: #fff; border: none; cursor: pointer; }
        .msg { margin-top: 10px; color: #c5221f; font-weight: bold; }
        .top-bar { width: 440px; margin: 0 auto 15px auto; }
        img.preview { width: 90px; margin-top: 8px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="control_panel.php">لوحة التحكم</a> | <a href="products.php">المنتجات</a>
    </div>

    <div class="box">
        <h3><?php echo $is_edit ? "تعديل منتج" : "إضافة منتج جديد"; ?></h3>

        <form method="POST" action="product_form.php" enctype="multipart/form-data">
            <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($edit_id); ?>">

            <label>اسم المنتج</label>
            <input type="text" name="product_name" value="<?php echo htmlspecialchars($product_name); ?>" required>

            <label>سعر المنتج</label>
            <input type="number" step="0.01" min="0" name="price" value="<?php echo htmlspecialchars($price); ?>" required>

            <label>كوبون الخصم</label>
            <input type="number" step="0.01" min="0" name="coupon" value="<?php echo htmlspecialchars($coupon); ?>" required>

            <label>المبلغ المتبقي</label>
            <input type="number" min="0" name="remaining" value="<?php echo htmlspecialchars($remaining); ?>" required>

            <label>صورة المنتج</label>
            <input type="file" name="image" accept="image/*">
            <?php if ($is_edit && $current_image != "") { ?>
                <img class="preview" src="<?php echo htmlspecialchars($current_image); ?>" alt="">
            <?php } ?>

            <button type="submit"><?php echo $is_edit ? "تحديث" : "حفظ"; ?></button>
            <?php if ($is_edit) { ?>
                <a href="products.php">إلغاء</a>
            <?php } ?>
        </form>

        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo htmlspecialchars($msg); ?></div>
        <?php } ?>
    </div>
</body>
</html>
