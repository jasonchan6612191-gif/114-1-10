<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("auth_check.php");
include("db_conn.php");

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID 不合法");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['product_name']);
    $code = trim($_POST['product_code']);
    $category = trim($_POST['category'] ?? '');
    $sdate = $_POST['stock_date'];
    $sqty = intval($_POST['stock_qty']);
    $shdate = $_POST['ship_date'];
    $shqty = intval($_POST['ship_qty']);
    $remain = $sqty - $shqty;

    $sql_update = "UPDATE product SET 
        product_name=?, 
        product_code=?, 
        category=?, 
        stock_date=?, 
        stock_qty=?, 
        ship_date=?, 
        ship_qty=?, 
        remain_qty=? 
        WHERE id=?";
    $stmt = mysqli_prepare($conn_SQL, $sql_update);
    mysqli_stmt_bind_param($stmt, 'ssssiiiii', $name, $code, $category, $sdate, $sqty, $shdate, $shqty, $remain, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: m_product.php");
    exit;
}

// 取出產品資料
$sql = "SELECT * FROM product WHERE id=?";
$stmt = mysqli_prepare($conn_SQL, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    die("找不到該產品");
}

// 取得分類列表(去重)
$category_result = mysqli_query($conn_SQL, "SELECT DISTINCT category FROM product WHERE category IS NOT NULL AND category <> '' ORDER BY category");
$categories = [];
while ($cat = mysqli_fetch_assoc($category_result)) {
    $categories[] = $cat['category'];
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="UTF-8">
<title>編輯產品</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="container py-4">

<h1 class="mb-4">編輯產品</h1>
<a href="m_product.php" class="btn btn-secondary mb-3">回產品管理</a>

<form method="post">
  <div class="mb-3">
    <label for="product_name" class="form-label">產品名稱</label>
    <input type="text" id="product_name" name="product_name" class="form-control" required value="<?= htmlspecialchars($row['product_name']) ?>">
  </div>
  <div class="mb-3">
    <label for="product_code" class="form-label">產品編號</label>
    <input type="text" id="product_code" name="product_code" class="form-control" required value="<?= htmlspecialchars($row['product_code']) ?>">
  </div>
  <div class="mb-3">
    <label for="category" class="form-label">產品分類</label>
    <select id="category" name="category" class="form-select">
      <option value="">-- 請選擇分類 --</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>" <?= ($cat === $row['category']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label for="stock_date" class="form-label">進貨日期</label>
    <input type="date" id="stock_date" name="stock_date" class="form-control" required value="<?= htmlspecialchars($row['stock_date']) ?>">
  </div>
  <div class="mb-3">
    <label for="stock_qty" class="form-label">進貨數量</label>
    <input type="number" id="stock_qty" name="stock_qty" class="form-control" required value="<?= htmlspecialchars($row['stock_qty']) ?>">
  </div>
  <div class="mb-3">
    <label for="ship_date" class="form-label">出貨日期</label>
    <input type="date" id="ship_date" name="ship_date" class="form-control" required value="<?= htmlspecialchars($row['ship_date']) ?>">
  </div>
  <div class="mb-3">
    <label for="ship_qty" class="form-label">出貨數量</label>
    <input type="number" id="ship_qty" name="ship_qty" class="form-control" required value="<?= htmlspecialchars($row['ship_qty']) ?>">
  </div>
  <button type="submit" class="btn btn-primary">更新</button>
</form>

</body>
</html>

