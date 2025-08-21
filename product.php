<?php
    // 連線資料庫設定
    $conn = mysqli_connect("192.168.10.227", "114-1-10", "SRdd7^RZ", "114_1_10");
    if (! $conn) {
        die("❌ 資料庫連線失敗: " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8");

    // 取得所有分類
    $categories = [];
    $sql        = "SELECT DISTINCT category FROM product ORDER BY category";
    $result     = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row['category'];
    }

    // 取得所有產品資料，依分類排序
    $products_by_cat = [];
    $sql             = "SELECT * FROM product ORDER BY category, product_name";
    $result          = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $products_by_cat[$row['category']][] = $row;
    }
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>產品介紹 - 鑫瑋網路通信工程</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* 可依需要調整產品卡片圖片大小 */
    .product-img {
      height: 150px;
      object-fit: contain;
    }
  </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">鑫瑋網路通信工程</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">首頁</a></li>
                    <li class="nav-item"><a class="nav-link active" href="product.php">產品介紹</a></li>
                    <li class="nav-item"><a class="nav-link" href="download.php">檔案下載</a></li>
                    <li class="nav-item"><a class="nav-link" href="service.php">客戶服務</a></li>
                  </ul>
              </div>
          </div>
      </nav>

    <header class="bg-primary text-white text-center py-5">
        <div class="container">
            <h1 class="display-4">產品介紹</h1>
            <p class="lead">探索我們提供的各項專業網路通信產品與服務</p>
          </div>
      </header>

    <section class="py-5">
        <div class="container">

      <!-- 分類按鈕 -->
            <div class="d-flex justify-content-center mb-4 flex-wrap">
                                                      <?php foreach ($categories as $index => $cat): ?>
                    <button class="btn btn-<?php echo $index === 0 ? 'primary' : 'outline-primary'; ?> m-1 category-btn" data-category="<?php echo htmlspecialchars($cat); ?>">
                                                                                  <?php echo htmlspecialchars($cat); ?>
                      </button>
                                                            <?php endforeach; ?>
              </div>

      <!-- 產品卡片區 -->
                                        <?php foreach ($categories as $index => $cat): ?>
              <div class="row g-4 category-section" id="cat-<?php echo htmlspecialchars($cat); ?>" style="<?php echo $index === 0 ? '' : 'display:none;'; ?>">
                                                            <?php foreach ($products_by_cat[$cat] ?? [] as $prod): ?>
                      <div class="col-md-3">
                          <div class="card h-100 shadow-sm">
                              <img src="<?php echo htmlspecialchars($prod['image_path'] ?? 'images/no-image.jpg'); ?>" alt="<?php echo htmlspecialchars($prod['product_name']); ?>" class="card-img-top product-img">
                              <div class="card-body">
                                  <h5 class="card-title"><?php echo htmlspecialchars($prod['product_name']); ?></h5>
                                  <p class="card-text mb-1">產品代碼:                                                                                                                                                                   <?php echo htmlspecialchars($prod['product_code']); ?></p>
                                  <p class="card-text mb-0">剩餘庫存:                                                                                                                                                                   <?php echo (int) $prod['remain_qty']; ?></p>
                                </div>
                            </div>
                        </div>
                                                                  <?php endforeach; ?>
                </div>
                                              <?php endforeach; ?>


    </div>
      </section>

    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">&copy; 2025 鑫瑋網路通信工程｜設計：HTML5 UP</p>
      </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // 切換分類顯示
    document.querySelectorAll('.category-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const category = btn.getAttribute('data-category');
        // 按鈕樣式切換
        document.querySelectorAll('.category-btn').forEach(b => {
          b.classList.remove('btn-primary');
          b.classList.add('btn-outline-primary');
        });
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-primary');
        // 內容顯示切換
        document.querySelectorAll('.category-section').forEach(sec => {
          sec.style.display = 'none';
        });
        const target = document.getElementById('cat-' + category);
        if (target) target.style.display = 'flex';
      });
    });
  </script>

</body>

</html>