<?php
include("auth_check.php");
include("db_conn.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['product_name']);
    $code = trim($_POST['product_code']);
    $sdate = $_POST['stock_date'];
    $sqty = intval($_POST['stock_qty']);
    $shdate = $_POST['ship_date'];
    $shqty = intval($_POST['ship_qty']);
    $remain = $sqty - $shqty;

    $stmt = mysqli_prepare($conn_SQL, "INSERT INTO product 
        (product_name, product_code, stock_date, stock_qty, ship_date, ship_qty, remain_qty) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssissi", $name, $code, $sdate, $sqty, $shdate, $shqty, $remain);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: m_product.php");
            exit;
        } else {
            echo "❌ 執行失敗：" . mysqli_error($conn_SQL);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "❌ 預備語句錯誤：" . mysqli_error($conn_SQL);
    }
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <title>新增產品</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container py-4">

    <h1 class="mb-4">新增產品</h1>
    <a href="m_product.php" class="btn btn-secondary mb-3">回產品管理</a>

    <form method="post">
        <div class="mb-3">
            <label for="product_name" class="form-label">產品名稱</label>
            <input type="text" name="product_name" id="product_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="product_code" class="form-label">產品編號</label>
            <input type="text" name="product_code" id="product_code" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="stock_date" class="form-label">進貨日期</label>
            <input type="date" name="stock_date" id="stock_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="stock_qty" class="form-label">進貨數量</label>
            <input type="number" name="stock_qty" id="stock_qty" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="ship_date" class="form-label">出貨日期</label>
            <input type="date" name="ship_date" id="ship_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="ship_qty" class="form-label">出貨數量</label>
            <input type="number" name="ship_qty" id="ship_qty" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">新增產品</button>
    </form>
     
</body>

</html>