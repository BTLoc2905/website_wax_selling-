<?php
require_once __DIR__ . '/../../includes/common.php';

function assetUrl($path) {
  if (!$path) {
    return '';
  }
  if (preg_match('#^(?:https?:)?//#', $path)) {
    return $path;
  }
  if (preg_match('#^(?:/|(?:\.\./|\./))* assets/#', $path)) {
    return preg_replace('#^(?:/|(?:\.\./|\./))* assets/#', '../../assets/', $path);
  }
  return '../../assets/images/product/' . ltrim($path, '/');
}

$user = current_user();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = db_fetch_one("SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = $id AND p.status = 'selling' AND c.status = 'active' LIMIT 1");
if (!$product) {
    http_response_code(404);
    echo '<p>Không tìm thấy sản phẩm.</p>';
    exit;
}

$stock = (int)($product['quantity'] ?? 0);
$isOutOfStock = $stock <= 0;
?>
<!DOCTYPE html>
<html class="light" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?php echo h($product['name']); ?> | QUÝ TỘC 1800</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../../fontawesome-free-6.7.2-web/css/all.min.css" />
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
                        "surface-container-low": "#f3f3f3", "secondary-fixed-dim": "#c7c6c6", "outline": "#747878",
                        "background": "#FDFBF7", "surface-bright": "#f9f9f9", "error-container": "#ffdad6",
                        "on-secondary": "#ffffff", "on-tertiary-fixed-variant": "#454747", "on-tertiary": "#ffffff",
                        "on-error-container": "#93000a", "on-surface": "#1a1c1c", "primary-fixed": "#e5e2e1",
                        "tertiary-fixed": "#e2e2e2", "tertiary": "#000000", "on-secondary-fixed": "#1b1c1c",
                        "on-secondary-container": "#646464", "surface-container-highest": "#e2e2e2",
                        "on-primary-container": "#858383", "on-error": "#ffffff", "primary-container": "#1c1b1b",
                        "on-primary-fixed-variant": "#474746", "error": "#ba1a1a", "inverse-surface": "#2f3131",
                        "surface-container": "#eeeeee", "surface-container-lowest": "#ffffff", "on-primary": "#ffffff",
                        "surface-tint": "#5f5e5e", "secondary": "#5e5e5e", "surface-dim": "#dadada",
                        "primary-fixed-dim": "#c8c6c5", "on-primary-fixed": "#1c1b1b",
                        "on-secondary-fixed-variant": "#464747", "inverse-on-surface": "#f1f1f1",
                        "secondary-fixed": "#e3e2e2", "inverse-primary": "#c8c6c5", "surface-variant": "#e2e2e2",
                        "on-tertiary-container": "#838484", "on-surface-variant": "#444748",
                        "outline-variant": "#c4c7c7", "surface": "#FDFBF7", "primary": "#1A1A1A",
                        "tertiary-fixed-dim": "#c6c6c6", "secondary-container": "#e3e2e2",
                        "surface-container-high": "#e8e8e8", "tertiary-container": "#1a1c1c",
                        "on-tertiary-fixed": "#1a1c1c", "on-background": "#1a1c1c"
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
            <a class="font-display-lg text-2xl tracking-tighter text-primary" href="../../index.php">
                <img src="../../assets/images/logo.jpg" alt="Quý Tộc 1800 Logo" class="h-8 w-auto" />
            </a>
            <div class="hidden md:flex gap-lg items-center">
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../../index.php">TRANG CHỦ</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../product.php">SẢN PHẨM</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../../about.php">GIỚI THIỆU</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../../news.php">TIN TỨC</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../../contact.php">LIÊN HỆ</a>
            </div>
            <div class="flex items-center gap-md">
                <form action="../product.php" method="get" class="relative hidden sm:block">
                    <input name="q"
                        class="w-[250px] bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm py-1 pr-8 placeholder:text-secondary-fixed-dim font-label-sm"
                        placeholder="Tìm kiếm..." type="text" />
                    <button type="submit" class="absolute right-0 top-1/2 -translate-y-1/2 text-secondary text-lg">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
                <a href="../../cart.php" class="relative hover:opacity-70 transition-opacity">
                    <span class="material-symbols-outlined text-primary">shopping_cart</span>
                    <span class="absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center cart-count"><?php echo cart_count(); ?></span>
                </a>
                <?php if ($user): ?>
                    <a href="../../account/profile.php" class="hover:opacity-70 transition-opacity flex items-center gap-1">
                        <span class="material-symbols-outlined text-primary">account_circle</span>
                        <span class="hidden lg:inline text-xs font-label-sm"><?php echo h($user['full_name']); ?></span>
                    </a>
                <?php else: ?>
                    <a href="../../account/login.php" class="hover:opacity-70 transition-opacity">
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
                <a href="../../index.php" class="hover:text-primary transition-colors">Trang chủ</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <a href="../product.php" class="hover:text-primary transition-colors">Sản phẩm</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary"><?php echo h($product['name']); ?></span>
            </div>
        </section>

        <!-- Product Detail Section -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                <!-- Product Image -->
                <div>
                    <div class="bg-white border border-black/5 aspect-square flex items-center justify-center overflow-hidden">
                        <img id="mainImg" src="<?php echo h(assetUrl($product['image'] ?: '../../assets/images/product/sample1.jpg')); ?>"
                            alt="<?php echo h($product['name']); ?>" class="w-full h-full object-contain" />
                    </div>
                    <div class="mt-3 p-3 bg-surface-container border border-black/5 text-[11px] text-secondary leading-relaxed">
                        <span class="material-symbols-outlined text-sm align-middle mr-1">info</span>
                        Hình ảnh thực tế, chất lượng sản phẩm luôn được kiểm duyệt kỹ.
                    </div>
                </div>

                <!-- Product Info -->
                <div class="flex flex-col">
                    <!-- Badges -->
                    <div class="flex gap-2 mb-4">
                        <?php if ($isOutOfStock): ?>
                            <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest bg-gray-500 text-white">Hết hàng</span>
                        <?php else: ?>
                            <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest bg-primary text-white">
                                <?php echo h($product['category_name']); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl font-light leading-tight tracking-tight mb-4"><?php echo h($product['name']); ?></h1>

                    <!-- Description -->
                    <p class="text-sm text-secondary leading-relaxed mb-6"><?php echo h($product['description']); ?></p>

                    <!-- Price -->
                    <div class="flex items-end gap-3 mb-4 pb-4 border-b border-black/5">
                        <span class="text-2xl font-bold text-primary"><?php echo number_format($product['sale_price'], 0, ',', '.'); ?>₫</span>
                    </div>

                    <!-- Stock Info -->
                    <?php if ($isOutOfStock): ?>
                        <div class="flex items-center gap-2 mb-4 p-3 bg-error-container text-error text-sm font-semibold">
                            <span class="material-symbols-outlined text-lg">warning</span>
                            Sản phẩm hiện đã hết hàng
                        </div>
                    <?php else: ?>
                        <div class="flex items-center gap-4 mb-6 text-sm">
                            <span class="text-secondary">Tồn kho: <strong class="text-primary"><?php echo $stock; ?></strong></span>
                            <span class="text-black/20">|</span>
                            <span class="text-secondary">Đơn vị: <strong class="text-primary"><?php echo h($product['unit']); ?></strong></span>
                        </div>
                    <?php endif; ?>

                    <!-- Add to Cart Form -->
                    <div class="mb-6">
                        <form method="post" action="../../cart.php?action=add" id="addToCartForm" <?php echo $isOutOfStock ? 'onsubmit="return false;"' : ''; ?>>
                            <input type="hidden" name="id" value="<?php echo h($product['id']); ?>" />
                            <div class="flex flex-col sm:flex-row gap-3 mb-3">
                                <div class="w-full sm:w-28">
                                    <label class="text-[10px] font-bold uppercase tracking-widest text-black/40 mb-1.5 block">Số lượng</label>
                                    <input type="number" id="qty" name="qty" min="1" max="<?php echo h($stock); ?>" value="1"
                                        class="w-full h-11 text-center border border-outline-variant bg-transparent focus:border-primary focus:ring-0 text-sm"
                                        data-max-stock="<?php echo h($stock); ?>" <?php echo $isOutOfStock ? 'disabled' : ''; ?> />
                                </div>
                                <div class="flex gap-3 flex-1 items-end">
                                    <button type="submit" name="redirect" value="cart"
                                        class="flex-1 h-11 bg-primary text-white text-[11px] font-bold uppercase tracking-widest hover:bg-neutral-800 transition-colors inline-flex items-center justify-center gap-2"
                                        <?php echo $isOutOfStock ? 'disabled' : ''; ?>>
                                        <span class="material-symbols-outlined text-sm">shopping_cart</span>
                                        Thêm vào giỏ
                                    </button>
                                    <button type="submit" name="redirect" value="checkout"
                                        class="flex-1 h-11 border border-primary text-primary text-[11px] font-bold uppercase tracking-widest hover:bg-primary hover:text-white transition-all inline-flex items-center justify-center gap-2"
                                        <?php echo $isOutOfStock ? 'disabled' : ''; ?>>
                                        <span class="material-symbols-outlined text-sm">bolt</span>
                                        Mua ngay
                                    </button>
                                </div>
                            </div>
                            <div id="qtyErrorMsg" class="text-error text-[11px] hidden"></div>
                        </form>
                    </div>

                    <!-- Trust Badges -->
                    <div class="flex flex-wrap gap-6 py-4 border-t border-black/5 text-[11px] text-secondary">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-sm text-primary">local_shipping</span>
                            Giao hàng nhanh
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-sm text-primary">shield</span>
                            Bảo mật thông tin
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-sm text-primary">verified</span>
                            Chính hãng 100%
                        </span>
                    </div>
                </div>
            </div>

            <!-- Product Details Tabs -->
            <div class="mt-16 pt-12 border-t border-black/10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Description -->
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-widest mb-4 pb-3 border-b border-black/10">Thông tin sản phẩm</h2>
                        <p class="text-sm text-secondary leading-relaxed"><?php echo h($product['description']); ?></p>
                    </div>

                    <!-- Specs -->
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-widest mb-4 pb-3 border-b border-black/10">Thông số kỹ thuật</h2>
                        <dl class="space-y-3">
                            <div class="flex justify-between py-2 border-b border-black/5">
                                <dt class="text-sm font-medium text-primary">Mã sản phẩm</dt>
                                <dd class="text-sm text-secondary"><?php echo h($product['sku']); ?></dd>
                            </div>
                            <div class="flex justify-between py-2 border-b border-black/5">
                                <dt class="text-sm font-medium text-primary">Nhà cung cấp</dt>
                                <dd class="text-sm text-secondary"><?php echo h($product['supplier']); ?></dd>
                            </div>
                            <div class="flex justify-between py-2 border-b border-black/5">
                                <dt class="text-sm font-medium text-primary">Phân loại</dt>
                                <dd class="text-sm text-secondary"><?php echo h($product['category_name']); ?></dd>
                            </div>
                            <div class="flex justify-between py-2">
                                <dt class="text-sm font-medium text-primary">Đơn vị</dt>
                                <dd class="text-sm text-secondary"><?php echo h($product['unit']); ?></dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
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
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../../index.php">Trang chủ</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../../about.php">Về Quý Tộc 1800</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../product.php">Sản phẩm nổi bật</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../../news.php">Tin tức & Sự kiện</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../../contact.php">Liên hệ với chúng tôi</a></li>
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
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../../contact.php">Góp ý, khiếu nại</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../../account/login.php">Đăng nhập tài khoản</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../../account/register.php">Đăng ký tài khoản</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../../cart.php">Giỏ hàng của bạn</a></li>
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
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../../index.php" title="Trang chủ">Trang chủ</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../../about.php" title="Giới thiệu">Giới thiệu</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../product.php" title="Sản phẩm">Sản phẩm</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../../news.php" title="Tin tức">Tin tức</a></li>
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../../contact.php" title="Liên hệ">Liên hệ</a></li>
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
    <script src="<?php echo h(asset_versioned_url('../../assets/js/auth.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../../assets/js/auth.security.enforcer.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../../assets/js/auth.modal.bridge.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../../assets/js/products.seed.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../../assets/js/store.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../../assets/js/ui.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('../../assets/js/auth.kick.guard.js')); ?>"></script>

    <script>
        (function () {
            const form = document.getElementById('addToCartForm');
            const qtyInput = document.getElementById('qty');
            const errorMsg = document.getElementById('qtyErrorMsg');

            function validateQty() {
                if (!qtyInput) return;
                const maxStock = parseInt(qtyInput.dataset.maxStock || qtyInput.max, 10) || 0;
                const value = qtyInput.value.trim();
                let errorMessage = '';

                if (value === '') {
                    errorMessage = 'Vui lòng nhập số lượng.';
                } else {
                    const qty = parseInt(value, 10);
                    if (isNaN(qty) || qty < 1) {
                        errorMessage = 'Số lượng phải lớn hơn hoặc bằng 1.';
                    } else if (qty > maxStock) {
                        errorMessage = 'Sản phẩm chỉ còn ' + maxStock + '.';
                    }
                }

                qtyInput.setCustomValidity(errorMessage);

                if (errorMsg) {
                    if (errorMessage) {
                        errorMsg.textContent = errorMessage;
                        errorMsg.classList.remove('hidden');
                    } else {
                        errorMsg.textContent = '';
                        errorMsg.classList.add('hidden');
                    }
                }
            }

            if (qtyInput) {
                if (form) {
                    form.addEventListener('submit', function(e) {
                        validateQty();
                        if (qtyInput.validity.valid === false) {
                            e.preventDefault();
                            qtyInput.reportValidity();
                            return false;
                        }
                    });
                }
                qtyInput.addEventListener('input', validateQty);
                qtyInput.addEventListener('change', validateQty);
                qtyInput.addEventListener('blur', validateQty);
            }

            // Cart badge update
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
