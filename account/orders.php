<?php
require_once __DIR__ . '/../includes/common.php';
require_login();
$q = trim($_GET['q'] ?? '');
$where = ['o.user_id = ?'];
$types = 'i';
$params = [(int)$user['id']];
if ($q !== '') {
  $like = '%' . $q . '%';
  $where[] = '(o.order_number LIKE ? OR o.phone LIKE ? OR o.shipping_address LIKE ?)';
  $types .= 'sss';
  $params[] = $like;
  $params[] = $like;
  $params[] = $like;
}
$orders = db_fetch_all_prepared('SELECT o.* FROM orders o WHERE ' . implode(' AND ', $where) . ' ORDER BY o.created_at DESC', $types, $params);
$orderIds = array_column($orders, 'id');
$orderItems = [];
if (!empty($orderIds)) {
    $orderIdsList = implode(',', array_map('intval', $orderIds));
    $rows = db_fetch_all('SELECT oi.*, p.name, p.sku FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id IN (' . $orderIdsList . ') ORDER BY oi.id');
    foreach ($rows as $row) {
        $orderItems[$row['order_id']][] = $row;
    }
}
$statusLabels = [
    'new' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipped' => 'Đã giao',
    'cancelled' => 'Đã huỷ',
];
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Lịch sử đơn hàng</title>
    <link rel="stylesheet" href="../bootstrap-4.6.2-dist/css/bootstrap.css" />
    <link rel="stylesheet" href="../assets/css/base.css" />
    <link rel="stylesheet" href="<?php echo h(asset_versioned_url('../assets/css/style.css')); ?>" />
    <link
      rel="stylesheet"
      href="../fontawesome-free-6.7.2-web/css/all.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
      <link rel="stylesheet" href="../assets/css/clean-styles.css" />
</head>
  <body>
    <?php render_topbar(); ?>
    <header class="mid-header">
      <div class="container">
        <div class="header-main">
          <div class="header-left">
            <!-- Search => /Product/product.php?q= -->
            <form
              action="../Product/product.php"
              method="get"
              class="search-bar"
              autocomplete="off"
            >
              <input
                type="text"
                name="query"
                placeholder="Tìm kiếm"
                autocomplete="off"
                autocapitalize="off"
                autocorrect="off"
                spellcheck="false"
                inputmode="search"
              />
              <button type="submit" aria-label="Tìm kiếm">
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>
            </form>
          </div>

          <div class="header-center">
            <a href="../index.php" class="logo">
              <img src="../assets/images/logo.jpg" alt="GENTLEMAN" />
            </a>
          </div>

          <div class="header-right">
            <a href="../cart.php" class="cart-link">
              <i class="fa-solid fa-cart-shopping"></i>
              GIỎ HÀNG (<span class="cart-count">0</span>)
            </a>
          </div>
        </div>
      </div>
    </header>

    <nav class="main-nav">
      <ul>
        <li><a href="../index.php">TRANG CHỦ</a></li>
        <li><a href="../about.php">GIỚI THIỆU</a></li>
        <li>
          <a href="../Product/product.php" class="js-products-url">SẢN PHẨM</a>
        </li>
        <li><a href="../news.php">TIN TỨC</a></li>
        <li><a href="../contact.php">LIÊN HỆ</a></li>
      </ul>
    </nav>

    <!-- Search redirect script -->
    <script>
      (function (w, d) {
        function getProductsURL() {
          var a =
            d.querySelector("nav.main-nav a.js-products-url") ||
            d.querySelector('nav.main-nav a[href*="product"]');
          return a && a.getAttribute("href")
            ? a.getAttribute("href")
            : "../Product/product.php";
        }

        var form = d.querySelector(".search-bar");
        if (!form) return;

        form.addEventListener(
          "submit",
          function (e) {
            e.preventDefault();
            var input = form.querySelector(
              'input[name="query"], input[name="q"]'
            );
            var q = ((input && input.value) || "").trim().replace(/\s+/g, " ");
            var raw = getProductsURL();
            var url = new URL(raw, w.location.href);
            if (q) url.searchParams.set("q", q);
            else url.searchParams.delete("q");
            w.location.href = url.pathname + (url.search ? url.search : "");
          },
          { passive: false }
        );
      })(window, document);
    </script>

    <!-- Welcome click => profile -->
    <script>
      (function (w, d) {
        function makeWelcomeClickable() {
          var el = d.querySelector(".welcome-user");
          if (el) {
            el.setAttribute("href", "./profile.php");
            return;
          }
          var target = d.querySelector(
            "#welcomeName, [data-welcome-name], .js-welcome-name"
          );
          if (!target) return;
          if (target.tagName !== "A") {
            var a = d.createElement("a");
            a.href = "./profile.php";
            a.className = "welcome-link";
            while (target.firstChild) a.appendChild(target.firstChild);
            target.appendChild(a);
          } else {
            target.setAttribute("href", "./profile.php");
          }
        }
        d.addEventListener("auth:ready", makeWelcomeClickable);
        if (w.AUTH && w.AUTH.ready) makeWelcomeClickable();
      })(window, document);
    </script>

    <!-- MAIN CONTENT -->
    <div class="container py-4">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-3">
        <div>
          <h3 class="mb-0">Lịch sử mua hàng</h3>
          <p class="text-muted mb-0">Đơn hàng gần nhất hiển thị lên trên.</p>
        </div>
        <form class="d-flex" method="get" action="">
          <input type="text" name="q" class="form-control form-control-sm me-2" value="<?php echo h($q); ?>" placeholder="Tìm theo mã / điện thoại / địa chỉ" />
          <button type="submit" class="btn btn-secondary btn-sm">Tìm</button>
        </form>
      </div>

      <?php if (empty($orders)): ?>
        <div class="alert alert-info">Chưa có đơn hàng. Hãy đặt hàng để xem lịch sử mua.</div>
      <?php else: ?>
        <?php foreach ($orders as $order): ?>
          <div class="card mb-4">
            <div class="card-body">
              <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-3">
                <div>
                  <h5 class="mb-1">Đơn hàng <?php echo h($order['order_number']); ?></h5>
                  <div class="text-muted small"><?php echo h($order['created_at']); ?></div>
                </div>
                <div class="text-end">
                  <span class="badge <?php echo $order['status'] === 'new' ? 'bg-secondary' : ($order['status'] === 'confirmed' ? 'bg-info' : ($order['status'] === 'shipped' ? 'bg-success' : 'bg-danger')); ?>">
                    <?php echo h($statusLabels[$order['status']] ?? ucfirst($order['status'])); ?>
                  </span>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                  <div><strong>Người nhận:</strong> <?php echo h($order['full_name']); ?></div>
                  <div><strong>Điện thoại:</strong> <?php echo h($order['phone']); ?></div>
                  <div><strong>Địa chỉ:</strong> <?php echo nl2br(h($order['shipping_address'])); ?></div>
                </div>
                <div class="col-md-6">
                  <div><strong>Phương thức thanh toán:</strong> <?php echo $order['payment_method'] === 'cash' ? 'Tiền mặt' : ($order['payment_method'] === 'bank' ? 'Chuyển khoản' : 'Thanh toán trực tuyến'); ?></div>
                  <div><strong>Tổng thanh toán:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>₫</div>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Sản phẩm</th>
                      <th class="text-center">Số lượng</th>
                      <th class="text-end">Đơn giá</th>
                      <th class="text-end">Thành tiền</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($orderItems[$order['id']] ?? [] as $item): ?>
                      <tr>
                        <td>
                          <?php echo h($item['name']); ?>
                          <div class="text-muted small">Mã: <?php echo h($item['sku']); ?></div>
                        </td>
                        <td class="text-center"><?php echo (int)$item['quantity']; ?></td>
                        <td class="text-end"><?php echo number_format($item['unit_price'], 0, ',', '.'); ?>₫</td>
                        <td class="text-end"><?php echo number_format($item['total_price'], 0, ',', '.'); ?>₫</td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
      <div class="site-footer">
        <div class="top-footer">
          <div class="container">
            <div class="row">
              <section class="widget-ft">
                <h4 class="title-menu">Thông tin</h4>
                <ul class="list-menu">
                  <li class="li_menu"><a href="../index.php">Trang chủ</a></li>
                  <li class="li_menu">
                    <a href="../about.php">Giới thiệu</a>
                  </li>
                  <li class="li_menu">
                    <a href="../Product/product.php">Sản phẩm</a>
                  </li>
                  <li class="li_menu"><a href="../news.php">Tin tức</a></li>
                  <li class="li_menu"><a href="../contact.php">Liên hệ</a></li>
                </ul>
              </section>

              <section class="widget-ft">
                <h4 class="title-menu">Hỗ trợ</h4>
                <ul class="list-menu">
                  <li class="li_menu"><a href="../index.php">Trang chủ</a></li>
                  <li class="li_menu">
                    <a href="../about.php">Giới thiệu</a>
                  </li>
                  <li class="li_menu">
                    <a href="../Product/product.php">Sản phẩm</a>
                  </li>
                  <li class="li_menu"><a href="../news.php">Tin tức</a></li>
                  <li class="li_menu"><a href="../contact.php">Liên hệ</a></li>
                </ul>
              </section>

              <section class="widget-ft">
                <h4 class="title-menu">Hướng dẫn</h4>
                <ul class="list-menu">
                  <li class="li_menu"><a href="../index.php">Trang chủ</a></li>
                  <li class="li_menu">
                    <a href="../about.php">Giới thiệu</a>
                  </li>
                  <li class="li_menu">
                    <a href="../Product/product.php">Sản phẩm</a>
                  </li>
                  <li class="li_menu"><a href="../news.php">Tin tức</a></li>
                  <li class="li_menu"><a href="../contact.php">Liên hệ</a></li>
                </ul>
              </section>

              <section class="widget-ft">
                <h4 class="title-menu">Chính sách</h4>
                <ul class="list-menu">
                  <li class="li_menu"><a href="../index.php">Trang chủ</a></li>
                  <li class="li_menu">
                    <a href="../about.php">Giới thiệu</a>
                  </li>
                  <li class="li_menu">
                    <a href="../Product/product.php">Sản phẩm</a>
                  </li>
                  <li class="li_menu"><a href="../news.php">Tin tức</a></li>
                  <li class="li_menu"><a href="../contact.php">Liên hệ</a></li>
                </ul>
              </section>

              <section class="wg-logo">
                <h4 class="title-menu">Liên hệ</h4>
                <ul class="contact">
                  <li>
                    <span class="txt_content_child">
                      <span
                        ><i
                          class="fa-solid fa-location-dot"
                          aria-hidden="true"
                        ></i
                      ></span>
                      140B-Tổ 3, Ấp Xóm Chùa, Tỉnh Tây Ninh
                    </span>
                  </li>
                  <li class="sdt">
                    <span
                      ><i class="fa-solid fa-phone" aria-hidden="true"></i
                    ></span>
                    <a href="tel:0338286525">0338286525</a>
                  </li>
                  <li class="sdt">
                    <span><i class="fa-solid fa-envelope"></i></span>
                    <a href="mailto:thanhloc29052006@gmail.com"
                      >thanhloc29052006@gmail.com</a
                    >
                  </li>
                </ul>
              </section>
            </div>
          </div>
        </div>

        <div class="mid-footer">
          <div class="container">
            <div class="row">
              <div class="fot_copyright">
                <span class="wsp"
                  >Cung cấp bởi <a href="javascript:;">Nhóm 7</a></span
                >
              </div>
              <nav class="fot_menu_copyright">
                <ul class="ul_menu_fot">
                  <li>
                    <a href="../index.php" title="Trang chủ">Trang chủ</a>
                  </li>
                  <li>
                    <a href="../about.php" title="Giới thiệu"
                      >Giới thiệu</a
                    >
                  </li>
                  <li>
                    <a href="../Product/product.php" title="Sản phẩm"
                      >Sản phẩm</a
                    >
                  </li>
                  <li>
                    <a href="../news.php" title="Tin tức">Tin tức</a>
                  </li>
                  <li>
                    <a href="../contact.php" title="Liên hệ">Liên hệ</a>
                  </li>
                </ul>
              </nav>
              <div class="pay_footer">
                <ul class="follow_option">
                  <li>
                    <a href="#"
                      ><img src="../assets/images/pay_1.webp" alt="Payment"
                    /></a>
                  </li>
                  <li>
                    <a href="#"
                      ><img src="../assets/images/pay_2.webp" alt="Payment"
                    /></a>
                  </li>
                  <li>
                    <a href="#"
                      ><img src="../assets/images/pay_3.webp" alt="Payment"
                    /></a>
                  </li>
                  <li>
                    <a href="#"
                      ><img src="../assets/images/pay_4.webp" alt="Payment"
                    /></a>
                  </li>
                  <li>
                    <a href="#"
                      ><img src="../assets/images/pay_5.webp" alt="Payment"
                    /></a>
                  </li>
                  <li>
                    <a href="#"
                      ><img src="../assets/images/pay_6.webp" alt="Payment"
                    /></a>
                  </li>
                  <li>
                    <a href="#"
                      ><img src="../assets/images/pay_7.webp" alt="Payment"
                    /></a>
                  </li>
                </ul>
              </div>
              <a
                href="#"
                id="back-to-top"
                class="backtop"
                title="Lên đầu trang"
              >
                <i class="fa-solid fa-angle-up" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <!-- Auth + Data + Store -->
    <script src="<?php echo h(asset_versioned_url('../assets/js/auth.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/auth.modal.bridge.js')); ?>"></script>
    <script src="../assets/js/products.seed.js"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/store.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/ui.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/products.app.js')); ?>"></script>


    <!-- Bootstrap JS -->
    <script
      src="../assets/js/jquery.slim.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="../bootstrap-4.6.2-dist/js/bootstrap.bundle.min.js"
      crossorigin="anonymous"
    ></script>
  </body>
</html>


