<?php
require_once __DIR__ . '/../includes/common.php';

$categorySlug = $_GET['category'] ?? 'all';
$q = trim($_GET['q'] ?? $_GET['query'] ?? '');
$priceMin = isset($_GET['priceMin']) && is_numeric($_GET['priceMin']) && (float)$_GET['priceMin'] > 0 ? (float)$_GET['priceMin'] : '';
$priceMax = isset($_GET['priceMax']) && is_numeric($_GET['priceMax']) && (float)$_GET['priceMax'] > 0 ? (float)$_GET['priceMax'] : '';
$sort = $_GET['sort'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;
$where = ['p.status = "selling"'];
$types = '';
$params = [];

if ($q !== '') {
    $like = $q . '%';
    $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.description LIKE ?)';
    $types .= 'sss';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($categorySlug !== 'all') {
    $where[] = 'c.slug = ?';
    $types .= 's';
    $params[] = $categorySlug;
}
$where[] = 'c.status = "active"';
if ($priceMin > 0) {
    $where[] = "p.sale_price >= $priceMin";
}
if ($priceMax > 0) {
    $where[] = "p.sale_price <= $priceMax";
}

$orderBy = 'p.created_at DESC';
switch ($sort) {
    case 'price-asc':
        $orderBy = 'p.sale_price ASC';
        break;
    case 'price-desc':
        $orderBy = 'p.sale_price DESC';
        break;
    case 'name-asc':
        $orderBy = 'p.name ASC';
        break;
    case 'name-desc':
        $orderBy = 'p.name DESC';
        break;
}

$whereSql = implode(' AND ', $where);
$countRow = db_fetch_one_prepared("SELECT COUNT(*) AS total FROM products p JOIN categories c ON p.category_id = c.id WHERE $whereSql", $types, $params);
$total = $countRow ? (int)$countRow['total'] : 0;
$pages = max(1, (int)ceil($total / $perPage));
if ($page > $pages) {
    $page = $pages;
}
$offset = ($page - 1) * $perPage;
$productsSql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE $whereSql ORDER BY $orderBy LIMIT ?, ?";
$products = db_fetch_all_prepared($productsSql, $types . 'ii', array_merge($params, [$offset, $perPage]));
$categories = db_fetch_all('SELECT * FROM categories WHERE status = "active" ORDER BY name');
$user = current_user();

function buildQuery(array $fields) {
    $params = [];
    foreach ($fields as $key) {
        if (isset($_GET[$key]) && $_GET[$key] !== '') {
            $params[] = urlencode($key) . '=' . urlencode($_GET[$key]);
        }
    }
    return $params ? '&' . implode('&', $params) : '';
}

function getStock(array $product) {
    return (int)($product['stock'] ?? $product['qty'] ?? $product['quantity'] ?? $product['inventory'] ?? 0);
}

function isOut(array $product) {
    $stock = getStock($product);
    if ($stock <= 0) {
        return true;
    }
    $status = strtolower(trim($product['status'] ?? ''));
    if ($status === 'hidden' || $status === 'inactive') {
        return true;
    }
    $badge = strtolower(trim($product['badge'] ?? ''));
    if ($badge === 'out_of_stock' || $badge === 'oos') {
        return true;
    }
    return false;
}

function badgeLabel(array $product) {
    $badge = strtolower(trim($product['badge'] ?? ''));
    if ($badge === 'sale') {
        return 'Sale';
    }
    if ($badge === 'new') {
        return 'New';
    }
    if ($badge === 'out_of_stock' || $badge === 'oos') {
        return 'Hết hàng';
    }
    return '';
}

function getRootUrl() {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    return rtrim(dirname(dirname($script)), '/\\');
}

function assetUrl($path) {
    if (!$path) {
        return '';
    }
    if (preg_match('#^(?:https?:)?//#', $path)) {
        return $path;
    }
    if (preg_match('#^(?:/|(?:\.\./|\./))* assets/#', $path)) {
        return preg_replace('#^(?:/|(?:\.\./|\./))* assets/#', '../assets/', $path);
    }
    return '../assets/images/product/' . ltrim($path, '/');
}
?>
<!DOCTYPE html>
<html class="light" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Sản Phẩm | QUÝ TỘC 1800</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css" />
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
                    "borderRadius": { "DEFAULT": "0px", "lg": "0px", "xl": "0px", "full": "9999px" },
                    "spacing": { "lg": "48px", "sm": "12px", "max-width": "1440px", "margin-mobile": "16px", "xl": "80px", "margin-desktop": "64px", "gutter": "24px", "xs": "4px", "base": "8px", "md": "24px" },
                    "fontFamily": { "display-lg": ["Inter","sans-serif"], "label-md": ["Inter","sans-serif"], "label-sm": ["Inter","sans-serif"], "body-md": ["Inter","sans-serif"], "body-lg": ["Inter","sans-serif"], "headline-md": ["Inter","sans-serif"], "headline-lg": ["Inter","sans-serif"] }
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
            <a class="font-display-lg text-2xl tracking-tighter text-primary" href="../index.php">
                <img src="../assets/images/logo.jpg" alt="Quý Tộc 1800 Logo" class="h-8 w-auto" />
            </a>
            <div class="hidden md:flex gap-lg items-center">
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../index.php">TRANG CHỦ</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-primary border-b-2 border-primary pb-2 transition-all"
                    href="./product.php">SẢN PHẨM</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../about.php">GIỚI THIỆU</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../news.php">TIN TỨC</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../contact.php">LIÊN HỆ</a>
            </div>
            <div class="flex items-center gap-md">
                <form action="./product.php" method="get" class="relative hidden sm:block">
                    <input name="q" value="<?php echo h($q); ?>"
                        class="w-[250px] bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm py-1 pr-8 placeholder:text-secondary-fixed-dim font-label-sm"
                        placeholder="Tìm kiếm..." type="text" />
                    <button type="submit" class="absolute right-0 top-1/2 -translate-y-1/2 text-secondary text-lg">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
                <a href="../cart.php" class="relative hover:opacity-70 transition-opacity">
                    <span class="material-symbols-outlined text-primary">shopping_cart</span>
                    <span class="absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center cart-count"><?php echo cart_count(); ?></span>
                </a>
                <?php if ($user): ?>
                    <a href="../account/profile.php" class="hover:opacity-70 transition-opacity flex items-center gap-1">
                        <span class="material-symbols-outlined text-primary">account_circle</span>
                        <span class="hidden lg:inline text-xs font-label-sm"><?php echo h($user['full_name']); ?></span>
                    </a>
                <?php else: ?>
                    <a href="../account/login.php" class="hover:opacity-70 transition-opacity">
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
                <a href="../index.php" class="hover:text-primary transition-colors">Trang chủ</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary">Sản phẩm</span>
            </div>
        </section>

        <!-- Search / Filter Bar -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-8">
            <form id="searchForm" method="get" autocomplete="off"
                class="bg-white border border-black/5 p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                    <!-- Search -->
                    <div class="lg:col-span-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-black/40 mb-1.5 block">Tìm kiếm</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-black/30 text-lg">search</span>
                            <input id="q" name="q" type="text" placeholder="Gõ từ khoá..." value="<?php echo h($q); ?>"
                                class="w-full h-10 pl-10 pr-3 bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm" />
                        </div>
                    </div>
                    <!-- Category -->
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-widest text-black/40 mb-1.5 block">Phân loại</label>
                        <select id="category" name="category" class="w-full h-10 bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm">
                            <option value="all">Tất cả</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo h($cat['slug']); ?>" <?php if ($categorySlug === $cat['slug']) echo 'selected'; ?>><?php echo h($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Price Min -->
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-widest text-black/40 mb-1.5 block">Giá từ</label>
                        <input id="priceMin" name="priceMin" type="text" inputmode="numeric" value="<?php echo ($priceMin !== '' ? h($priceMin) : ''); ?>"
                            class="w-full h-10 bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm" />
                    </div>
                    <!-- Price Max -->
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-widest text-black/40 mb-1.5 block">Đến</label>
                        <input id="priceMax" name="priceMax" type="text" inputmode="numeric" value="<?php echo ($priceMax !== '' ? h($priceMax) : ''); ?>"
                            class="w-full h-10 bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm" />
                    </div>
                    <!-- Sort + Actions -->
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-widest text-black/40 mb-1.5 block">Sắp xếp</label>
                        <select id="sort" name="sort" class="w-full h-10 bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm">
                            <option value="">Mặc định</option>
                            <option value="price-asc" <?php if ($sort === 'price-asc') echo 'selected'; ?>>Giá tăng</option>
                            <option value="price-desc" <?php if ($sort === 'price-desc') echo 'selected'; ?>>Giá giảm</option>
                            <option value="name-asc" <?php if ($sort === 'name-asc') echo 'selected'; ?>>Tên A→Z</option>
                            <option value="name-desc" <?php if ($sort === 'name-desc') echo 'selected'; ?>>Tên Z→A</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 mt-5 justify-end">
                    <button type="submit"
                        class="bg-primary text-white px-6 py-2.5 text-[11px] font-bold uppercase tracking-widest hover:bg-neutral-800 transition-colors inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">tune</span> Tìm
                    </button>
                    <button type="button" id="svReset"
                        class="border border-black/10 px-6 py-2.5 text-[11px] font-bold uppercase tracking-widest hover:bg-surface-container transition-colors">
                        Xóa bộ lọc
                    </button>
                </div>
            </form>
        </section>

        <!-- Product Grid -->
        <section class="max-w-max-width mx-auto px-margin-desktop pb-16">
            <?php if (empty($products)): ?>
                <div class="text-center py-16 bg-white border border-black/5">
                    <span class="material-symbols-outlined text-5xl text-black/10 mb-3">search_off</span>
                    <p class="text-sm text-secondary">Không tìm thấy sản phẩm phù hợp.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-gutter gap-y-xl" id="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php
                            $out = isOut($product);
                            $badge = badgeLabel($product);
                            $stock = getStock($product);
                            $hasOld = isset($product['original_price']) && $product['original_price'] > $product['sale_price'];
                            $image = assetUrl($product['image'] ?: '../assets/images/product/sample1.jpg');
                        ?>
                        <div class="group flex flex-col bg-white border border-black/5 hover:border-black/10 hover:shadow-[0_20px_40px_rgba(0,0,0,0.04)] transition-all duration-500 overflow-hidden <?php echo $out ? 'opacity-70' : ''; ?>">
                            <div class="relative aspect-[4/5] overflow-hidden bg-[#FBFBFB]">
                                <a href="pages/product_detail.php?id=<?php echo h($product['id']); ?>" class="w-full h-full block">
                                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?php echo h($image); ?>" alt="<?php echo h($product['name']); ?>" />
                                </a>

                                <!-- Badge -->
                                <?php if ($badge || $out): ?>
                                    <div class="absolute top-4 left-4 z-10 flex gap-2">
                                        <?php if ($badge): ?>
                                            <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest <?php echo $badge === 'Sale' ? 'bg-error text-white' : 'bg-black text-white'; ?>">
                                                <?php echo h($badge); ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($out && $badge !== 'Hết hàng'): ?>
                                            <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest bg-gray-500 text-white">Hết hàng</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Quick Add Button -->
                                <?php if (!$out): ?>
                                <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out z-20">
                                    <button class="w-full bg-black text-white py-3 text-[11px] font-bold uppercase tracking-[0.2em] hover:bg-neutral-800 transition-colors btn-add-to-cart"
                                        type="button" data-product-id="<?php echo h($product['id']); ?>" data-product-name="<?php echo h($product['name']); ?>" data-product-stock="<?php echo h($stock); ?>">
                                        Thêm vào giỏ
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>

                            <!-- Product Info -->
                            <div class="p-5 flex flex-col flex-grow">
                                <p class="text-[10px] font-bold text-black/40 uppercase tracking-[0.2em] mb-2">
                                    <?php echo h($product['category_name'] ?? 'BST 1800'); ?>
                                </p>
                                <h3 class="text-sm font-semibold text-black leading-snug mb-3 group-hover:text-neutral-600 transition-colors line-clamp-2 min-h-[40px]">
                                    <a href="pages/product_detail.php?id=<?php echo h($product['id']); ?>">
                                        <?php echo h($product['name']); ?>
                                    </a>
                                </h3>
                                <div class="mt-auto pt-3 border-t border-black/5 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-black tracking-tight">
                                            <?php echo number_format($product['sale_price'], 0, ',', '.'); ?>₫
                                        </span>
                                        <?php if ($hasOld): ?>
                                            <span class="text-xs text-secondary line-through">
                                                <?php echo number_format($product['original_price'], 0, ',', '.'); ?>₫
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <!-- Stock indicator -->
                                    <span class="text-[10px] <?php echo $out ? 'text-secondary' : ($stock <= 5 ? 'text-orange-500' : 'text-green-600'); ?>">
                                        <?php echo $out ? 'Hết hàng' : 'Còn ' . $stock; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if ($total > 0 && $pages > 1): ?>
                <nav class="flex justify-center mt-12" aria-label="Phân trang">
                    <div class="flex items-center gap-2">
                        <a href="?page=<?php echo max(1, $page - 1); ?><?php echo buildQuery(['q','category','priceMin','priceMax','sort']); ?>"
                            class="w-10 h-10 flex items-center justify-center border border-black/10 text-sm <?php echo $page === 1 ? 'opacity-30 pointer-events-none' : 'hover:bg-primary hover:text-white'; ?> transition-colors"
                            aria-label="Trang trước">
                            <span class="material-symbols-outlined text-sm">chevron_left</span>
                        </a>
                        <?php for ($i = 1; $i <= $pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo buildQuery(['q','category','priceMin','priceMax','sort']); ?>"
                                class="w-10 h-10 flex items-center justify-center border text-sm font-medium transition-colors <?php echo $i === $page ? 'bg-primary text-white border-primary' : 'border-black/10 hover:bg-surface-container'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        <a href="?page=<?php echo min($pages, $page + 1); ?><?php echo buildQuery(['q','category','priceMin','priceMax','sort']); ?>"
                            class="w-10 h-10 flex items-center justify-center border border-black/10 text-sm <?php echo $page === $pages ? 'opacity-30 pointer-events-none' : 'hover:bg-primary hover:text-white'; ?> transition-colors"
                            aria-label="Trang sau">
                            <span class="material-symbols-outlined text-sm">chevron_right</span>
                        </a>
                    </div>
                </nav>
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
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../index.php">Trang chủ</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../about.php">Về Quý Tộc 1800</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./product.php">Sản phẩm nổi bật</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../news.php">Tin tức & Sự kiện</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../contact.php">Liên hệ với chúng tôi</a></li>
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
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../contact.php">Góp ý, khiếu nại</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../account/login.php">Đăng nhập tài khoản</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../account/register.php">Đăng ký tài khoản</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../cart.php">Giỏ hàng của bạn</a></li>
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
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../index.php" title="Trang chủ">Trang chủ</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../about.php" title="Giới thiệu">Giới thiệu</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="./product.php" title="Sản phẩm">Sản phẩm</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../news.php" title="Tin tức">Tin tức</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../contact.php" title="Liên hệ">Liên hệ</a></li>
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
    <script src="<?php echo h(asset_versioned_url('../assets/js/auth.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/auth.security.enforcer.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/auth.modal.bridge.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/store.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/ui.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../assets/js/auth.kick.guard.js')); ?>"></script>

    <script>
        // Reset filter
        document.getElementById('svReset')?.addEventListener('click', function() {
            const form = document.getElementById('searchForm');
            if (!form) return;
            form.querySelector('[name="q"]').value = '';
            form.querySelector('[name="category"]').value = 'all';
            form.querySelector('[name="priceMin"]').value = '';
            form.querySelector('[name="priceMax"]').value = '';
            form.querySelector('[name="sort"]').value = '';
            form.submit();
        });

        function updateHeaderCartCount(nextCount) {
            const normalized = Number(nextCount);
            const value = Number.isFinite(normalized) ? Math.max(0, normalized) : 0;
            window.SERVER_CART_COUNT = value;
            window.SERVER_CART_COUNT_SOURCE = 'server';
            document.querySelectorAll('.cart-count').forEach(el => {
                el.textContent = String(value);
            });
            try { window.dispatchEvent(new CustomEvent('cart:changed')); } catch (_) {}
        }

        async function addToServerCart(productId, qty) {
            const endpoint = <?php echo json_encode(app_rel_url('cart.php')); ?> + '?action=add';
            const body = new URLSearchParams({
                id: String(productId),
                qty: String(qty),
                redirect: 'none'
            });

            const response = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body.toString()
            });

            if (!response.ok) {
                throw new Error('Máy chủ không phản hồi khi thêm giỏ hàng.');
            }

            return response.json();
        }

        // Handle "Add to Cart" button clicks
        document.querySelectorAll('.btn-add-to-cart').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                if (this.disabled) {
                    alert('Sản phẩm này hiện đã hết hàng.');
                    return;
                }

                const productId = this.dataset.productId;
                const productName = this.dataset.productName;
                const productStock = parseInt(this.dataset.productStock, 10) || 0;

                if (!productId) {
                    alert('Lỗi: Không tìm thấy ID sản phẩm');
                    return;
                }

                if (!window.SERVER_AUTH_STATE?.loggedIn) {
                    const loginUrl = <?php echo json_encode(app_rel_url('account/login.php')); ?>;
                    alert('Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.');
                    window.location.href = loginUrl;
                    return;
                }

                if (productStock <= 0) {
                    alert('Sản phẩm này hiện không có sẵn.');
                    return;
                }

                this.disabled = true;
                const prevHTML = this.innerHTML;
                this.innerHTML = 'ĐANG THÊM...';

                addToServerCart(productId, 1)
                    .then((data) => {
                        if (data && data.success) {
                            updateHeaderCartCount(data.cart_count);
                            this.innerHTML = 'ĐÃ THÊM';
                            setTimeout(() => { this.innerHTML = prevHTML; }, 1200);
                            return;
                        }
                        if (data && data.message) {
                            alert(data.message);
                        } else {
                            alert('Không thể thêm sản phẩm vào giỏ hàng lúc này.');
                        }
                        this.innerHTML = prevHTML;
                    })
                    .catch((err) => {
                        console.error('Error adding to cart:', err);
                        alert('Có lỗi xảy ra khi thêm vào giỏ. Vui lòng thử lại.');
                        this.innerHTML = prevHTML;
                    })
                    .finally(() => {
                        if (!this.dataset.productStock || Number(this.dataset.productStock) > 0) {
                            this.disabled = false;
                        }
                    });
            });
        });

        // Cart badge update
        (function () {
            function updateCartBadge() {
                const counts = document.querySelectorAll(".cart-count");
                const count = window.SVUI?.getCartCount?.() || 0;
                counts.forEach(el => el.textContent = count);
            }
            window.addEventListener("cart:changed", updateCartBadge);
            window.addEventListener("storage", (e) => {
                if (e.key && e.key.startsWith("sv_cart_user_")) updateCartBadge();
            });
            setTimeout(updateCartBadge, 500);
        })();
    </script>
</body>

</html>

