<?php
require_once __DIR__ . '/includes/common.php';

function getProductStock(int $productId): int {
    $productId = max(0, $productId);
    if ($productId <= 0) {
        return 0;
    }
    $row = db_fetch_one("SELECT quantity FROM products WHERE id = $productId LIMIT 1");
    return $row ? max(0, (int)$row['quantity']) : 0;
}

function addCartNotice(string $message): void {
    if (!isset($_SESSION['cart_messages']) || !is_array($_SESSION['cart_messages'])) {
        $_SESSION['cart_messages'] = [];
    }
    $_SESSION['cart_messages'][] = $message;
}

function isAjaxCartRequest(): bool {
  $accept = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');
  $xhr = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
  $redirect = strtolower((string)($_POST['redirect'] ?? $_GET['redirect'] ?? ''));
  return $xhr || strpos($accept, 'application/json') !== false || $redirect === 'none';
}

function cartJsonResponse(bool $success, string $message = '', int $addedQty = 0): void {
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode([
    'success' => $success,
    'message' => $message,
    'added_qty' => max(0, $addedQty),
    'cart_count' => (int)cart_count(),
  ]);
  exit;
}

$action = $_REQUEST['action'] ?? '';
$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add') {
  $isAjax = isAjaxCartRequest();
    if (!$user) {
    if ($isAjax) {
    cartJsonResponse(false, 'Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.');
    }
      flash_message('Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.');
      redirect(app_rel_url('account/login.php') . '?redirect=' . urlencode(app_url('cart.php')));
    }
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $qty = isset($_POST['qty']) ? max(1, (int)$_POST['qty']) : 1;
    $addedQty = 0;
    $notice = '';
        if ($id > 0) {
            $stock = getProductStock($id);
            if ($stock <= 0) {
        $notice = 'Sản phẩm hiện hết hàng, không thể thêm vào giỏ.';
            } else {
        $currentCart = get_cart();
        $inCart = max(0, (int)($currentCart[$id] ?? 0));
        $remain = max(0, $stock - $inCart);
        if ($remain <= 0) {
          $notice = 'Sản phẩm chỉ còn ' . $stock . ' cái và bạn đã thêm tối đa trong giỏ.';
        } else {
          $addedQty = min($qty, $remain);
          cart_add_item($id, $addedQty);
          if ($addedQty < $qty) {
            $notice = 'Số lượng vượt quá tồn kho. Đã thêm ' . $addedQty . ' sản phẩm, tối đa còn lại trong kho là ' . $stock . '.';
          }
        }
            }
        }
    if ($notice !== '') {
      addCartNotice($notice);
    }

    if ($isAjax) {
      cartJsonResponse($addedQty > 0, $notice, $addedQty);
    }

        $redirect = $_POST['redirect'] ?? 'cart';
        if ($redirect === 'checkout') {
            redirect(app_url('checkout.php'));
        }
        redirect(app_url('cart.php'));
    }
    if ($action === 'update') {
        $quantities = $_POST['qty'] ?? [];
        if (is_array($quantities)) {
            foreach ($quantities as $id => $qty) {
                $id = (int)$id;
                $qty = max(0, (int)$qty);
                if ($id <= 0) {
                    continue;
                }
                $stock = getProductStock($id);
                if ($stock <= 0) {
                    cart_remove_item($id);
                    addCartNotice('Sản phẩm đã hết hàng và được xóa khỏi giỏ.');
                    continue;
                }
                if ($qty < 1) {
                    cart_remove_item($id);
                    continue;
                }
                if ($qty > $stock) {
                    addCartNotice('Sản phẩm chỉ còn ' . $stock . '. Không cập nhật số lượng.');
                    continue;
                }
                cart_update_item($id, $qty);
            }
        }
        redirect(app_url('cart.php'));
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'remove') {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            cart_remove_item($id);
        }
        redirect(app_url('cart.php'));
    }
    if ($action === 'clear') {
        cart_clear();
        redirect(app_url('cart.php'));
    }
    if ($action === 'cancel_order') {
        $orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
        if ($orderId > 0 && $user && !empty($user['id'])) {
            $userId = (int)$user['id'];
            $order = db_fetch_one("SELECT id, status FROM orders WHERE id = $orderId AND user_id = $userId LIMIT 1");
            if ($order && $order['status'] === 'new') {
          $stmt = db_prepare('UPDATE orders SET status = ? WHERE id = ? AND user_id = ?');
          $cancelledStatus = 'cancelled';
          $stmt->bind_param('sii', $cancelledStatus, $orderId, $userId);
          $stmt->execute();
          addCartNotice('Đơn hàng đã được huỷ. Dữ liệu đơn vẫn được lưu trong hệ thống.');
            } else {
                addCartNotice('Không thể huỷ đơn hàng này, hoặc đơn hàng đã được xử lý.');
            }
        }
        redirect(app_url('cart.php'));
    }
    if ($action === 'add') {
      $isAjax = isAjaxCartRequest();
      if (!$user) {
      if ($isAjax) {
        cartJsonResponse(false, 'Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.');
      }
        flash_message('Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.');
        redirect(app_rel_url('account/login.php') . '?redirect=' . urlencode(app_url('cart.php')));
      }
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $qty = isset($_GET['qty']) ? max(1, (int)$_GET['qty']) : 1;
      $addedQty = 0;
      $notice = '';
        if ($id > 0) {
            $stock = getProductStock($id);
            if ($stock <= 0) {
          $notice = 'Sản phẩm hiện hết hàng, không thể thêm vào giỏ.';
            } else {
          $currentCart = get_cart();
          $inCart = max(0, (int)($currentCart[$id] ?? 0));
          $remain = max(0, $stock - $inCart);
          if ($remain <= 0) {
            $notice = 'Sản phẩm chỉ còn ' . $stock . ' cái và bạn đã thêm tối đa trong giỏ.';
          } else {
            $addedQty = min($qty, $remain);
            if ($addedQty < $qty) {
              $notice = 'Số lượng đã được điều chỉnh xuống ' . $addedQty . ' do tồn kho còn lại không đủ.';
            }
            cart_add_item($id, $addedQty);
                }
            }
        }
      if ($notice !== '') {
        addCartNotice($notice);
      }
      if ($isAjax) {
        cartJsonResponse($addedQty > 0, $notice, $addedQty);
      }
        redirect(app_url('cart.php'));
    }
}

  // Auto-sync stale cart quantities to current stock and show a clear notice.
  $cartSnapshot = get_cart();
  if (!empty($cartSnapshot)) {
    $ids = array_map('intval', array_keys($cartSnapshot));
    $ids = array_values(array_filter($ids, function ($v) { return $v > 0; }));
    if (!empty($ids)) {
      $idList = implode(',', $ids);
      $productRows = db_fetch_all("SELECT id, name, sku, quantity FROM products WHERE id IN ($idList)");
      $productMap = [];
      foreach ($productRows as $r) {
        $productMap[(int)$r['id']] = $r;
      }

      foreach ($cartSnapshot as $pid => $qty) {
        $pid = (int)$pid;
        $qty = (int)$qty;
        $row = $productMap[$pid] ?? null;
        $stock = $row ? max(0, (int)$row['quantity']) : 0;

        if ($stock <= 0) {
          if ($qty > 0) {
            cart_remove_item($pid);
            addCartNotice('Sản phẩm "' . ($row['name'] ?? ('Mã ' . $pid)) . '" hiện đã hết hàng, đã được xóa khỏi giỏ.');
          }
          continue;
        }

        if ($qty > $stock) {
          cart_update_item($pid, $stock);
          addCartNotice('Sản phẩm "' . ($row['name'] ?? ('Mã ' . $pid)) . '" chỉ còn ' . $stock . ' sản phẩm, giỏ hàng đã giảm về mức tối đa.');
        }
      }
    }
  }

// Đồng bộ lại cookie count sau khi đã auto-sync giỏ hàng theo tồn kho.
setcookie('SV_CART_COUNT', (string)cart_count(), 0, '/');

// Xóa auto-sync messages để không hiển thị trên trang cart
unset($_SESSION['cart_messages']);

$user = current_user();
$items = cart_items();
$total = cart_total();
$query = trim($_GET['query'] ?? $_GET['q'] ?? '');

$orderHistory = [];
$orderItemsByOrder = [];
if ($user && !empty($user['id'])) {
    $userId = (int)$user['id'];
    $orderHistory = db_fetch_all("SELECT o.* FROM orders o WHERE o.user_id = $userId ORDER BY o.created_at DESC LIMIT 5");
    $orderIds = array_column($orderHistory, 'id');
    if (!empty($orderIds)) {
        $orderIdsList = implode(',', array_map('intval', $orderIds));
        $rows = db_fetch_all("SELECT oi.*, p.name, p.sku FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id IN ($orderIdsList) ORDER BY oi.order_id, oi.id");
        foreach ($rows as $row) {
            $orderItemsByOrder[$row['order_id']][] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Giỏ Hàng | QUÝ TỘC 1800</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="./fontawesome-free-6.7.2-web/css/all.min.css" />
    <style>
        :root { --soft-cream: #FDFBF7; }
        body { background-color: var(--soft-cream); font-family: 'Inter', sans-serif; color: #1a1c1c; }
        .font-sans { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }
        html { scroll-behavior: smooth; }
        .grain-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 50; opacity: 0.03; background-image: url("https://www.transparenttextures.com/patterns/paper.png"); }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-low": "#f3f3f3",
                        "secondary-fixed-dim": "#c7c6c6",
                        "outline": "#747878",
                        "background": "#FDFBF7",
                        "surface-bright": "#f9f9f9",
                        "error-container": "#ffdad6",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed-variant": "#454747",
                        "on-tertiary": "#ffffff",
                        "on-error-container": "#93000a",
                        "on-surface": "#1a1c1c",
                        "primary-fixed": "#e5e2e1",
                        "tertiary-fixed": "#e2e2e2",
                        "tertiary": "#000000",
                        "on-secondary-fixed": "#1b1c1c",
                        "on-secondary-container": "#646464",
                        "surface-container-highest": "#e2e2e2",
                        "on-primary-container": "#858383",
                        "on-error": "#ffffff",
                        "primary-container": "#1c1b1b",
                        "on-primary-fixed-variant": "#474746",
                        "error": "#ba1a1a",
                        "inverse-surface": "#2f3131",
                        "surface-container": "#eeeeee",
                        "surface-container-lowest": "#ffffff",
                        "on-primary": "#ffffff",
                        "surface-tint": "#5f5e5e",
                        "secondary": "#5e5e5e",
                        "surface-dim": "#dadada",
                        "primary-fixed-dim": "#c8c6c5",
                        "on-primary-fixed": "#1c1b1b",
                        "on-secondary-fixed-variant": "#464747",
                        "inverse-on-surface": "#f1f1f1",
                        "secondary-fixed": "#e3e2e2",
                        "inverse-primary": "#c8c6c5",
                        "surface-variant": "#e2e2e2",
                        "on-tertiary-container": "#838484",
                        "on-surface-variant": "#444748",
                        "outline-variant": "#c4c7c7",
                        "surface": "#FDFBF7",
                        "primary": "#1A1A1A",
                        "tertiary-fixed-dim": "#c6c6c6",
                        "secondary-container": "#e3e2e2",
                        "surface-container-high": "#e8e8e8",
                        "tertiary-container": "#1a1c1c",
                        "on-tertiary-fixed": "#1a1c1c",
                        "on-background": "#1a1c1c"
                    },
                    "borderRadius": {
                        "DEFAULT": "0px",
                        "lg": "0px",
                        "xl": "0px",
                        "full": "9999px"
                    },
                    "spacing": {
                        "lg": "48px",
                        "sm": "12px",
                        "max-width": "1440px",
                        "margin-mobile": "16px",
                        "xl": "80px",
                        "margin-desktop": "64px",
                        "gutter": "24px",
                        "xs": "4px",
                        "base": "8px",
                        "md": "24px"
                    },
                    "fontFamily": {
                        "display-lg": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "headline-md": ["Inter", "sans-serif"],
                        "headline-lg": ["Inter", "sans-serif"]
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-background text-on-background antialiased">
    <div class="grain-overlay"></div>

    <!-- TopNavBar -->
    <nav class="w-full top-0 sticky z-40 bg-surface border-b border-tertiary-fixed" id="main-nav">
        <div class="flex justify-between items-center px-margin-desktop py-[20px] max-w-max-width mx-auto">
            <a class="font-display-lg text-2xl tracking-tighter text-primary" href="./index.php">
                <img src="./assets/images/logo.jpg" alt="Quý Tộc 1800 Logo" class="h-8 w-auto" />
            </a>
            <div class="hidden md:flex gap-lg items-center">
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="./index.php">TRANG CHỦ</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="./Product/product.php">SẢN PHẨM</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="./about.php">GIỚI THIỆU</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="./news.php">TIN TỨC</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="./contact.php">LIÊN HỆ</a>
            </div>
            <div class="flex items-center gap-md">
                <form action="./Product/product.php" method="get" class="relative hidden sm:block">
                    <input name="q"
                        class="w-[250px] bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm py-1 pr-8 placeholder:text-secondary-fixed-dim font-label-sm"
                        placeholder="Tìm kiếm..." type="text" />
                    <button type="submit" class="absolute right-0 top-1/2 -translate-y-1/2 text-secondary text-lg">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
                <a href="./cart.php" class="relative hover:opacity-70 transition-opacity">
                    <span class="material-symbols-outlined text-primary">shopping_cart</span>
                    <span class="absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center cart-count"><?php echo cart_count(); ?></span>
                </a>
                <?php if ($user): ?>
                    <a href="./account/profile.php" class="hover:opacity-70 transition-opacity flex items-center gap-1">
                        <span class="material-symbols-outlined text-primary">account_circle</span>
                        <span class="hidden lg:inline text-xs font-label-sm"><?php echo h($user['full_name']); ?></span>
                    </a>
                <?php else: ?>
                    <a href="./account/login.php" class="hover:opacity-70 transition-opacity">
                        <span class="material-symbols-outlined text-primary">login</span>
                    </a>
                <?php endif; ?>
                <button class="md:hidden">
                    <span class="material-symbols-outlined text-primary">menu</span>
                </button>
            </div>
        </div>
    </nav>

    <main>
        <!-- Breadcrumb -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-4 border-b border-black/5">
            <div class="flex items-center gap-2 text-[11px] font-label-sm uppercase tracking-widest text-secondary">
                <a href="./index.php" class="hover:text-primary transition-colors">Trang chủ</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary">Giỏ hàng</span>
            </div>
        </section>

        <!-- Cart Content -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-12">

            <!-- User Info / Login Notice -->
            <?php if ($user): ?>
                <div class="flex items-center gap-3 mb-6 p-4 bg-surface-container border border-black/5">
                    <span class="material-symbols-outlined text-primary">person</span>
                    <span class="text-sm">Giỏ hàng của: <strong><?php echo h($user['full_name'] ?? $user['name'] ?? 'Khách'); ?></strong>
                    (<?php echo h($user['email'] ?? ''); ?>)</span>
                </div>
            <?php else: ?>
                <div class="flex items-center gap-3 mb-6 p-4 bg-error-container border border-error/20">
                    <span class="material-symbols-outlined text-error">warning</span>
                    <span class="text-sm">Bạn chưa đăng nhập. <a href="<?php echo h(app_rel_url('account/login.php') . '?redirect=' . urlencode(app_url('cart.php'))); ?>" class="font-semibold underline">Đăng nhập</a> để thanh toán nhanh hơn.</span>
                </div>
            <?php endif; ?>

            <?php if (empty($items)): ?>
                <!-- Empty Cart -->
                <div class="text-center py-20 border border-black/5 bg-white">
                    <span class="material-symbols-outlined text-6xl text-black/10 mb-4">shopping_cart</span>
                    <h2 class="text-xl font-light mb-3 text-secondary">Giỏ hàng trống</h2>
                    <p class="text-sm text-secondary mb-6">Bạn chưa có sản phẩm nào trong giỏ hàng.</p>
                    <a href="./Product/product.php"
                        class="inline-flex items-center gap-2 bg-primary text-white px-8 py-3 text-[11px] font-bold uppercase tracking-widest hover:bg-neutral-800 transition-colors">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                        Tiếp tục mua sắm
                    </a>
                </div>
            <?php else: ?>
                <!-- Cart Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items (2 cols) -->
                    <div class="lg:col-span-2">
                        <form method="post" action="cart.php?action=update">
                            <!-- Cart Table -->
                            <div class="overflow-x-auto mb-6">
                                <table class="w-full bg-white border border-black/5">
                                    <thead>
                                        <tr class="border-b border-black/10">
                                            <th class="text-left p-4 text-[10px] font-bold uppercase tracking-widest text-black/40">Sản phẩm</th>
                                            <th class="text-center p-4 text-[10px] font-bold uppercase tracking-widest text-black/40">Đơn giá</th>
                                            <th class="text-center p-4 text-[10px] font-bold uppercase tracking-widest text-black/40">Số lượng</th>
                                            <th class="text-right p-4 text-[10px] font-bold uppercase tracking-widest text-black/40">Thành tiền</th>
                                            <th class="p-4"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($items as $item): ?>
                                            <tr class="border-b border-black/5 cart-item-row" data-item-id="<?php echo h($item['id']); ?>" data-price="<?php echo (float)$item['sale_price']; ?>" data-stock="<?php echo (int)$item['quantity']; ?>">
                                                <td class="p-4">
                                                    <div class="flex items-center gap-4">
                                                        <a href="./Product/pages/product_detail.php?id=<?php echo h($item['id']); ?>" class="flex-none w-20 h-20 overflow-hidden bg-surface-container">
                                                            <img src="<?php echo h(normalizeAssetUrl($item['image'] ?: 'assets/images/product/sample1.jpg')); ?>" alt="<?php echo h($item['name']); ?>" class="w-full h-full object-cover" />
                                                        </a>
                                                        <div>
                                                            <h3 class="text-sm font-semibold leading-snug mb-1">
                                                                <a href="./Product/pages/product_detail.php?id=<?php echo h($item['id']); ?>" class="text-primary hover:text-secondary transition-colors"><?php echo h($item['name']); ?></a>
                                                            </h3>
                                                            <div class="text-[11px] text-secondary space-x-2">
                                                                <span>Mã: <?php echo h($item['sku']); ?></span>
                                                                <span><?php echo h($item['category_name']); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center p-4 text-sm font-medium whitespace-nowrap"><?php echo number_format($item['sale_price'], 0, ',', '.'); ?>₫</td>
                                                <td class="text-center p-4">
                                                    <div class="flex flex-col items-center gap-1">
                                                        <input type="number" name="qty[<?php echo h($item['id']); ?>]" min="1" max="<?php echo (int)$item['quantity']; ?>" value="<?php echo max(1, min((int)$item['cart_quantity'], (int)$item['quantity'])); ?>"
                                                            class="w-20 h-9 text-center border border-outline-variant bg-transparent focus:border-primary focus:ring-0 text-sm cart-qty-input" data-item-id="<?php echo h($item['id']); ?>" />
                                                        <span class="text-[10px] text-secondary">Còn <?php echo (int)$item['quantity']; ?></span>
                                                        <div class="text-error text-[11px] cart-qty-error" style="display:none;"></div>
                                                    </div>
                                                </td>
                                                <td class="text-right p-4 text-sm font-bold whitespace-nowrap cart-line-total" data-item-id="<?php echo h($item['id']); ?>"><?php echo number_format($item['line_total'], 0, ',', '.'); ?>₫</td>
                                                <td class="text-center p-4">
                                                    <a href="cart.php?action=remove&id=<?php echo h($item['id']); ?>"
                                                        class="text-secondary hover:text-error transition-colors">
                                                        <span class="material-symbols-outlined text-xl">close</span>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Cart Actions -->
                            <div class="flex flex-wrap gap-3 mb-6">
                                <a href="cart.php?action=clear"
                                    class="inline-flex items-center gap-2 border border-black/10 px-5 py-2.5 text-[11px] font-bold uppercase tracking-widest hover:bg-error hover:text-white hover:border-error transition-all"
                                    onclick="return confirm('Xóa toàn bộ giỏ hàng?');">
                                    <span class="material-symbols-outlined text-sm">delete</span>
                                    Xóa giỏ hàng
                                </a>
                                <button type="submit"
                                    class="inline-flex items-center gap-2 bg-primary text-white px-5 py-2.5 text-[11px] font-bold uppercase tracking-widest hover:bg-neutral-800 transition-colors">
                                    <span class="material-symbols-outlined text-sm">sync</span>
                                    Cập nhật giỏ hàng
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Order Summary Sidebar -->
                    <aside class="lg:sticky lg:top-24 self-start">
                        <div class="bg-white border border-black/5 p-6">
                            <h3 class="text-sm font-bold uppercase tracking-widest mb-6 pb-3 border-b border-black/10">Tóm tắt đơn hàng</h3>

                            <div class="flex justify-between items-center py-3 border-b border-black/5">
                                <span class="text-sm text-secondary">Tổng số sản phẩm:</span>
                                <span class="text-sm font-bold" id="cart-total-count"><?php echo cart_count(); ?></span>
                            </div>

                            <div class="flex justify-between items-center py-4">
                                <span class="text-base font-semibold">Tổng tạm tính:</span>
                                <span class="text-lg font-bold" id="cart-total-amount"><?php echo number_format($total, 0, ',', '.'); ?></span><span class="text-lg font-bold">₫</span>
                            </div>

                            <?php if (!$user): ?>
                                <div class="p-3 bg-error-container text-sm mb-4">
                                    Bạn cần <a href="<?php echo h(app_rel_url('account/login.php') . '?redirect=' . urlencode(app_url('cart.php'))); ?>" class="font-semibold underline">đăng nhập</a> để thanh toán.
                                </div>
                            <?php endif; ?>

                            <div class="space-y-3 mt-4">
                                <a href="checkout.php"
                                    class="block w-full bg-primary text-white text-center py-3.5 text-[11px] font-bold uppercase tracking-widest hover:bg-neutral-800 transition-colors">
                                    Tiến hành thanh toán
                                </a>
                                <a href="./Product/product.php"
                                    class="block w-full text-center py-3 border border-black/10 text-[11px] font-bold uppercase tracking-widest text-primary hover:bg-surface-container transition-colors">
                                    Tiếp tục mua sắm
                                </a>
                            </div>

                            <p class="text-[11px] text-secondary mt-4 leading-relaxed">Bạn có thể điều chỉnh số lượng sản phẩm, sau đó bấm Cập nhật giỏ hàng để lưu thay đổi.</p>
                        </div>
                    </aside>
                </div>
            <?php endif; ?>

            <!-- Order History -->
            <?php if ($user): ?>
                <section class="mt-16 pt-12 border-t border-black/10">
                    <div class="mb-8">
                        <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-black/40 mb-2">Lịch sử mua hàng</p>
                        <h2 class="text-2xl font-light">Đơn Hàng Gần Đây</h2>
                    </div>

                    <?php if (!empty($orderHistory)): ?>
                        <div class="space-y-4">
                            <?php foreach ($orderHistory as $order): ?>
                                <div class="bg-white border border-black/5 overflow-hidden">
                                    <!-- Order Header -->
                                    <div class="flex flex-wrap items-center justify-between gap-4 p-5 border-b border-black/5 bg-surface-container-low">
                                        <div>
                                            <div class="text-sm font-bold">Đơn hàng <?php echo h($order['order_number']); ?></div>
                                            <div class="text-[11px] text-secondary">Ngày: <?php echo h($order['created_at']); ?></div>
                                        </div>
                                        <div class="flex items-center gap-3 flex-wrap">
                                            <?php
                                            $statusText = match($order['status']) {
                                                'new' => 'Chờ xử lý',
                                                'confirmed' => 'Đã xác nhận',
                                                'shipped' => 'Đã giao',
                                                'cancelled' => 'Đã huỷ',
                                                default => ucfirst($order['status'])
                                            };
                                            $statusClass = match($order['status']) {
                                                'new' => 'bg-yellow-100 text-yellow-800',
                                                'confirmed' => 'bg-blue-100 text-blue-800',
                                                'shipped' => 'bg-green-100 text-green-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                            ?>
                                            <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest <?php echo $statusClass; ?>"><?php echo h($statusText); ?></span>
                                            <span class="text-sm font-medium">Tổng: <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>₫</span>
                                            <?php if ($order['status'] === 'new'): ?>
                                                <a href="cart.php?action=cancel_order&order_id=<?php echo h($order['id']); ?>"
                                                    class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest border border-error text-error hover:bg-error hover:text-white transition-all"
                                                    onclick="return confirm('Bạn có chắc muốn huỷ đơn hàng này?');">Huỷ đơn</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <!-- Order Items -->
                                    <div class="overflow-x-auto">
                                        <table class="w-full">
                                            <thead>
                                                <tr class="border-b border-black/5">
                                                    <th class="text-left p-3 text-[10px] font-bold uppercase tracking-widest text-black/40">Sản phẩm</th>
                                                    <th class="text-center p-3 text-[10px] font-bold uppercase tracking-widest text-black/40">Số lượng</th>
                                                    <th class="text-right p-3 text-[10px] font-bold uppercase tracking-widest text-black/40">Thành tiền</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($orderItemsByOrder[$order['id']] ?? [] as $item): ?>
                                                    <tr class="border-b border-black/5 last:border-b-0">
                                                        <td class="p-3">
                                                            <div class="text-sm font-medium"><?php echo h($item['name']); ?></div>
                                                            <div class="text-[11px] text-secondary">Mã: <?php echo h($item['sku']); ?></div>
                                                        </td>
                                                        <td class="text-center p-3 text-sm"><?php echo (int)$item['quantity']; ?></td>
                                                        <td class="text-right p-3 text-sm font-medium"><?php echo number_format($item['total_price'], 0, ',', '.'); ?>₫</td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12 bg-white border border-black/5">
                            <span class="material-symbols-outlined text-4xl text-black/10 mb-3">receipt_long</span>
                            <p class="text-sm text-secondary">Bạn chưa có đơn hàng nào. Sau khi mua, lịch sử đơn hàng sẽ xuất hiện ở đây.</p>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

        </section>
    </main>

    <!-- Footer -->
    <footer class="footer bg-[#1a1c1c] text-white pt-12 mt-16 font-sans">
        <div class="site-footer">
            <div class="top-footer max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-b border-white/10 pb-12">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 lg:grid-cols-5 gap-8">
                    
                    <div class="widget-ft">
                        <h4 class="title-menu font-bold text-sm uppercase tracking-widest mb-6">
                            <a role="button" class="flex justify-between items-center w-full md:cursor-auto" data-toggle="collapse" aria-expanded="false" data-target="#collapseListMenu01" aria-controls="collapseListMenu01">
                                Thông tin <i class="fa fa-plus md:hidden text-white/50" aria-hidden="true"></i>
                            </a>
                        </h4>
                        <div class="block" id="collapseListMenu01">
                            <ul class="list-menu space-y-3">
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./index.php">Trang chủ</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./about.php">Về Quý Tộc 1800</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./Product/product.php">Sản phẩm nổi bật</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./news.php">Tin tức & Sự kiện</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./contact.php">Liên hệ với chúng tôi</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="widget-ft">
                        <h4 class="title-menu font-bold text-sm uppercase tracking-widest mb-6">
                            <a role="button" class="flex justify-between items-center w-full md:cursor-auto" data-toggle="collapse" aria-expanded="false" data-target="#collapseListMenu02" aria-controls="collapseListMenu02">
                                Hỗ trợ <i class="fa fa-plus md:hidden text-white/50" aria-hidden="true"></i>
                            </a>
                        </h4>
                        <div class="block" id="collapseListMenu02">
                            <ul class="list-menu space-y-3">
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Tìm kiếm</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./contact.php">Góp ý, khiếu nại</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./account/login.php">Đăng nhập tài khoản</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./account/register.php">Đăng ký tài khoản</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./cart.php">Giỏ hàng của bạn</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="widget-ft">
                        <h4 class="title-menu font-bold text-sm uppercase tracking-widest mb-6">
                            <a role="button" class="flex justify-between items-center w-full md:cursor-auto" data-toggle="collapse" aria-expanded="false" data-target="#collapseListMenu03" aria-controls="collapseListMenu03">
                                Hướng dẫn <i class="fa fa-plus md:hidden text-white/50" aria-hidden="true"></i>
                            </a>
                        </h4>
                        <div class="time_work block" id="collapseListMenu03">
                            <ul class="list-menu space-y-3">
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Hướng dẫn mua hàng</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Hướng dẫn thanh toán</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Hướng dẫn giao nhận</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Điều khoản dịch vụ</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Câu hỏi thường gặp</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="widget-ft">
                        <h4 class="title-menu font-bold text-sm uppercase tracking-widest mb-6">
                            <a role="button" class="flex justify-between items-center w-full md:cursor-auto" data-toggle="collapse" aria-expanded="false" data-target="#collapseListMenu04" aria-controls="collapseListMenu04">
                                Chính sách <i class="fa fa-plus md:hidden text-white/50" aria-hidden="true"></i>
                            </a>
                        </h4>
                        <div class="time_work block" id="collapseListMenu04">
                            <ul class="list-menu space-y-3">
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Chính sách bảo mật</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Chính sách vận chuyển</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Chính sách đổi trả</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Chính sách bảo hành</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="#">Quy định sử dụng</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="wg-logo md:col-span-1">
                        <h4 class="title-menu icon_none_first font-bold text-sm uppercase tracking-widest mb-6">
                            <a>Liên hệ</a>
                        </h4>
                        <ul class="contact space-y-4">
                            <li class="flex items-start gap-3">
                                <span class="txt_content_child flex gap-3">
                                    <span class="mt-1 opacity-60"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                                    <span class="text-sm text-white/70 leading-relaxed">Tầng 6 - Tòa nhà Ladeco - 266 Đội Cấn, Hà Nội</span>
                                </span>
                            </li>
                            <li class="sdt flex items-center gap-3">
                                <span class="opacity-60"><i class="fa fa-phone" aria-hidden="true"></i></span>
                                <a class="text-sm text-white/70 hover:text-white transition-colors" href="tel:19006750">1900 6750</a>
                            </li>
                            <li class="sdt flex items-center gap-3">
                                <span class="opacity-60"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                                <a class="text-sm text-white/70 hover:text-white transition-colors" href="mailto:support@sapo.vn"> support@sapo.vn</a>
                            </li>					
                        </ul>
                    </div>

                </div>
            </div>

            <div class="mid-footer max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative">
                <div class="flex flex-col lg:flex-row justify-between items-center gap-6">
                    <div class="fot_copyright">
                        <span class="wsp text-sm text-white/50"><span class="mobile"><a class="hover:text-white" target="_blank" href="https://www.sapo.vn/thiet-ke-website-ban-hang.html?utm_source=themes&amp;utm_campaign=themes_footer_4032026&amp;utm_medium=referral&amp;utm_content=link_web_website_ban_hang">Website bán hàng</a> thiết kế bởi Sapo</span></span>
                    </div>
                    
                    <div class="fot_menu_copyright hidden md:block">
                        <ul class="ul_menu_fot flex flex-wrap gap-6 justify-center">
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="./index.php" title="Trang chủ">Trang chủ</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="./about.php" title="Giới thiệu">Giới thiệu</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="./Product/product.php" title="Sản phẩm">Sản phẩm</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="./news.php" title="Tin tức">Tin tức</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="./contact.php" title="Liên hệ">Liên hệ</a></li>
                        </ul>
                    </div>

                    <div class="pay_footer">
                        <ul class="follow_option flex flex-wrap gap-2 justify-center">
                            <li><a href="#"><img class="h-6" src="//bizweb.dktcdn.net/100/004/366/themes/900241/assets/pay_1.png?1773133712734" alt="Pay"></a></li>
                            <li><a href="#"><img class="h-6" src="//bizweb.dktcdn.net/100/004/366/themes/900241/assets/pay_2.png?1773133712734" alt="Pay"></a></li>
                            <li><a href="#"><img class="h-6" src="//bizweb.dktcdn.net/100/004/366/themes/900241/assets/pay_3.png?1773133712734" alt="Pay"></a></li>
                            <li><a href="#"><img class="h-6" src="//bizweb.dktcdn.net/100/004/366/themes/900241/assets/pay_4.png?1773133712734" alt="Pay"></a></li>
                            <li><a href="#"><img class="h-6" src="//bizweb.dktcdn.net/100/004/366/themes/900241/assets/pay_5.png?1773133712734" alt="Pay"></a></li>
                            <li><a href="#"><img class="h-6" src="//bizweb.dktcdn.net/100/004/366/themes/900241/assets/pay_6.png?1773133712734" alt="Pay"></a></li>
                            <li><a href="#"><img class="h-6" src="//bizweb.dktcdn.net/100/004/366/themes/900241/assets/pay_7.png?1773133712734" alt="Pay"></a></li>
                        </ul>
                    </div>
                </div>
                
                <a href="#" id="back-to-top" class="backtop absolute right-4 lg:right-8 top-8 w-10 h-10 bg-white/10 hover:bg-white text-white/80 hover:text-black flex items-center justify-center rounded-full transition-all" title="Lên đầu trang"><i class="fa fa-angle-up text-lg" aria-hidden="true"></i></a>
            </div>
        </div>
    </footer>

    <?php if ($user): ?>
        <script>
            window.SERVER_AUTH_STATE = {
                loggedIn: true,
                user: {
                    name: <?php echo json_encode($user['full_name'] ?? $user['name'] ?? ''); ?>,
                    email: <?php echo json_encode($user['email'] ?? ''); ?>
                }
            };
        </script>
    <?php endif; ?>
    <script>
        window.SERVER_CART_COUNT = <?php echo (int)cart_count(); ?>;
    </script>
    <script src="<?php echo h(asset_versioned_url('./assets/js/auth.js')); ?>"></script>
    <script src="./assets/js/auth.security.enforcer.js"></script>
    <script src="<?php echo h(asset_versioned_url('./assets/js/auth.modal.bridge.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('./assets/js/store.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('./assets/js/ui.js')); ?>"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cartCountEls = document.querySelectorAll('.cart-count');
            const cartTotalCount = document.getElementById('cart-total-count');
            const cartTotalAmount = document.getElementById('cart-total-amount');
            const cartItemRows = document.querySelectorAll('.cart-item-row');

            function formatCurrency(amount) {
                return Math.round(amount).toLocaleString('vi-VN');
            }

            function updateCartTotals() {
                let totalQty = 0;
                let totalAmount = 0;

                cartItemRows.forEach(row => {
                    const input = row.querySelector('.cart-qty-input');
                    const qty = parseInt(input.value, 10) || 0;
                    const price = parseFloat(row.dataset.price);
                    const lineTotal = qty * price;

                    totalQty += qty;
                    totalAmount += lineTotal;
                });

                cartCountEls.forEach(el => el.textContent = totalQty);
                if (cartTotalCount) cartTotalCount.textContent = totalQty;
                if (cartTotalAmount) cartTotalAmount.textContent = formatCurrency(totalAmount);
            }

            document.querySelectorAll('.cart-qty-input').forEach(input => {
                input.addEventListener('change', function() {
                    const row = this.closest('.cart-item-row');
                    const itemId = this.dataset.itemId;
                    const stock = parseInt(row.dataset.stock, 10);
                    const price = parseFloat(row.dataset.price);
                    const errorDiv = row.querySelector('.cart-qty-error');

                    let qty = parseInt(this.value, 10) || 0;
                    let errorMsg = '';

                    if (isNaN(qty) || qty < 1) {
                        qty = 1;
                        errorMsg = 'Số lượng phải >= 1.';
                    } else if (qty > stock) {
                        qty = stock;
                        errorMsg = 'Chỉ còn ' + stock + ' sản phẩm.';
                    }

                    this.value = qty;

                    if (errorMsg) {
                        errorDiv.textContent = errorMsg;
                        errorDiv.style.display = 'block';
                        setTimeout(() => { errorDiv.style.display = 'none'; }, 3000);
                    } else {
                        errorDiv.style.display = 'none';
                    }

                    const lineTotal = qty * price;
                    const lineTotalSpan = row.querySelector('.cart-line-total');
                    lineTotalSpan.textContent = formatCurrency(lineTotal) + '₫';

                    updateCartTotals();

                    if (!errorMsg && qty > 0) {
                        const formData = new FormData();
                        formData.append('action', 'update');
                        formData.append('qty[' + itemId + ']', qty);

                        fetch('cart.php', {
                            method: 'POST',
                            body: formData
                        }).catch(err => {
                            console.error('Error saving cart:', err);
                        });
                    }
                });

                input.addEventListener('blur', function() {
                    const row = this.closest('.cart-item-row');
                    const stock = parseInt(row.dataset.stock, 10);
                    let qty = parseInt(this.value, 10) || 1;

                    if (qty < 1) qty = 1;
                    if (qty > stock) qty = stock;

                    if (this.value !== qty.toString()) {
                        this.value = qty;
                        this.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
            });

            updateCartTotals();
        });
    </script>

    <script>
        (function (w, d) {
            var serverCount = <?php echo (int)cart_count(); ?>;
            var isEmptyCart = <?php echo empty($items) ? 'true' : 'false'; ?>;

            w.SERVER_CART_COUNT = serverCount;
            w.SERVER_CART_COUNT_SOURCE = 'server';
            d.querySelectorAll('.cart-count').forEach(function (el) {
                if (el) el.textContent = String(serverCount);
            });

            if (isEmptyCart && w.AUTH?.getCurrentUser) {
                try {
                    var user = w.AUTH.getCurrentUser();
                    var email = user && user.email ? String(user.email).toLowerCase() : '';
                    if (email) {
                        localStorage.removeItem('sv_cart_user_' + email);
                    }
                } catch (_) {}
            }

            try {
                w.dispatchEvent(new CustomEvent('cart:changed'));
            } catch (_) {}
        })(window, document);
    </script>
</body>

</html>
