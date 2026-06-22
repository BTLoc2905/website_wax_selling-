<?php
require_once __DIR__ . '/includes/common.php';

$user = current_user();
$newProducts = db_fetch_all(
    'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.status = "selling" AND c.status = "active" ORDER BY p.created_at DESC LIMIT 8'
);

function assetUrl($path)
{
    if (!$path) {
        return '';
    }
    if (preg_match('#^(?:https?:)?//#', $path)) {
        return $path;
    }
    if (preg_match('#^(\.\./|\./)?assets/#', $path)) {
        return $path;
    }
    return './assets/images/product/' . ltrim($path, '/');
}

function badgeLabel($value)
{
    $badge = strtolower(trim((string) $value));
    if ($badge === 'sale') {
        return 'Sale';
    }
    if ($badge === 'new') {
        return 'Mới';
    }
    if ($badge === 'out_of_stock' || $badge === 'oos') {
        return 'Hết hàng';
    }
    return '';
}

function formatPrice($value)
{
    return number_format((int) $value, 0, ',', '.') . '₫';
}
?>
<!DOCTYPE html>
<html class="light" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>QUÝ TỘC 1800 | Sáp Vuốt Tóc Cao Cấp</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="./fontawesome-free-6.7.2-web/css/all.min.css" />
    <style>
        :root {
            --soft-cream: #FDFBF7;
        }

        body {
            background-color: var(--soft-cream);
            font-family: 'Inter', sans-serif;
            color: #1a1c1c;
        }

        .font-sans {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        html {
            scroll-behavior: smooth;
        }

        .grain-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 50;
            opacity: 0.03;
            background-image: url("https://www.transparenttextures.com/patterns/paper.png");
        }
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
            <!-- Brand Logo -->
            <a class="font-display-lg text-2xl tracking-tighter text-primary" href="./index.php">
                <img src="./assets/images/logo.jpg" alt="Quý Tộc 1800 Logo" class="h-8 w-auto" />
            </a>
            <!-- Navigation Links -->
            <div class="hidden md:flex gap-lg items-center">
                <a class="font-label-md text-label-md uppercase tracking-widest text-primary border-b-2 border-primary pb-2 transition-all"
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
            <!-- Trailing Actions -->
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
                    <span
                        class="absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center cart-count">0</span>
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
        <!-- Main Hero Banner (Full Width) -->
        <section class="relative w-full h-[870px] overflow-hidden bg-primary-container">
            <div class="absolute inset-0">
                <img class="w-full h-full object-cover opacity-80 scale-105 transition-transform duration-[10000ms] hover:scale-100"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBk7eHnLOVpwkDxWS4ohvhmUxJdjSWg_U0tN5_ADGlQe3gRxgtooHNCiNiFhZ78qyDMj0cgG7GuOy2a8Xg_saXYQqP0cnoJGaRyQevTe7MLFt3uPD_0lSsAIH_waGDH21vwAr3NAEPzbg3oNB9xIOLj8FoZ2eR3OiX784RCOR9Trizq6ukmXIQlXDJ7SXCqhN-1aqXOBz3qd1MUL0LRvrBl6WnekzN9WGKmcIeq0gCjk8DOChHSslltzplI7Zvyy96QctgwG6sZNpiD" />
                <div class="absolute inset-0 bg-gradient-to-r from-black/40 to-transparent"></div>
            </div>
            <div
                class="relative h-full max-w-max-width mx-auto px-margin-desktop flex flex-col justify-center items-start text-on-primary">
                <p class="text-[10px] font-bold uppercase tracking-[0.4em] mb-4 animate-fade-in opacity-80">Di Sản Từ Năm
                    1892</p>
                <h1 class="text-4xl md:text-5xl font-light mb-6 leading-tight max-w-2xl tracking-tight">Nghệ Thuật Tạo Kiểu Tóc Cổ Điển
                </h1>
                <p class="text-sm font-light mb-8 max-w-md opacity-80 leading-relaxed">Khám phá dòng sản phẩm
                    sáp vuốt tóc cao cấp được chế tác theo công thức truyền thống, mang lại vẻ ngoài lịch lãm và khẳng
                    định vị thế quý tộc.</p>
                <div class="flex gap-4">
                    <a class="bg-white text-black px-8 py-3 text-[10px] font-bold uppercase tracking-widest hover:bg-neutral-100 transition-all"
                        href="./Product/product.php">MUA NGAY</a>
                    <a class="border border-white/30 text-white px-8 py-3 text-[10px] font-bold uppercase tracking-widest hover:bg-white hover:text-black transition-all"
                        href="./about.php">KHÁM PHÁ</a>
                </div>
            </div>
        </section>

        <!-- 3 Small Category Banners (Grid) -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Category 1 -->
                <a href="./Product/product.php?category=1"
                    class="group relative h-[400px] overflow-hidden cursor-pointer">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD7fCWGt_GqRz_2mN08gX-n7Vx7JsTrfu7n-Oky-I6KOaT6dBsPC5Fbww5CyLwfoaaqNATTPeC56A2EEq7DrMHcZF74q10uEroxtVqDbQ5j5eGKmYbOtKLbAxyCFKzRmKF-xdNRXNQ3n9_yDCQNqcqVjf6DFIyDMfS-_9cxQn4pYdBSPH8MqTAZnSGfGlWW2bwxu-NsjRXRmoqdFShSnXexVGxSdNP5lBtnK8KqOK1ZWXHdWfzC_aA13cRcUWICufmpNAOfmFJm12St" />
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all duration-500"></div>
                    <div class="absolute bottom-8 left-8 text-white">
                        <h3 class="text-xl font-semibold mb-1 tracking-tight">SÁP VUỐT TÓC</h3>
                        <p class="text-[9px] font-bold uppercase tracking-[0.2em] opacity-70">Độ bóng cao & Giữ nếp</p>
                    </div>
                </a>
                <!-- Category 2 -->
                <a href="./Product/product.php?category=2"
                    class="group relative h-[400px] overflow-hidden cursor-pointer">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB9qnrKlPDP8GVdhWydpYvwyKBbGSYlAG39vHYOHrc2Te_BLeoys78BL0zCeeaYxBJznO_TqRjEG_Hf8roTcrW_sfXvQeqxblfJv1d8GRyP5s4y5xJMfC_SuUqARqXReFS878C6bBbCzFdoc3vS9yjZPQmpn-aywN3HdIcrzdwNPTM74zro8pmRtizzjgTA1LWpvFLjKRbCrtgg-GNYcXaL5VbHEF4F0jxaUHh3XyhpnXghDxgXbjSzYQ9shiQrVRFH-nh1zz9CfDu8" />
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all duration-500"></div>
                    <div class="absolute bottom-8 left-8 text-white">
                        <h3 class="text-xl font-semibold mb-1 tracking-tight">GÔM XỊT TÓC</h3>
                        <p class="text-[9px] font-bold uppercase tracking-[0.2em] opacity-70">Mờ tự nhiên & Linh hoạt</p>
                    </div>
                </a>
                <!-- Category 3 -->
                <a href="./Product/product.php?category=4"
                    class="group relative h-[400px] overflow-hidden cursor-pointer">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBfV9OTbHgrlod2TB81a0mPjTlj7dvVIyDBe309kDyiwfUeajRXg9VbhjYeBdJg01-x0--lSOBnMhSl-d8S6g3Jp2SUfvXJlMmkAvwyG2fTLNnqVfv0kfYy5sCTfOUPD_m0PUoTbRHdBquvlbmmiLSfo3cZH3NX7mZ9CVt6SZETopRvubTx9RBKmu7BzXJMiFaSI-1nyFP_nDwiic6ri4_h2gB27bhF6e7sXAzLJokB-pKpCFdEv9zo2gx3aVS7werKSfkJG4kK-73x" />
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all duration-500"></div>
                    <div class="absolute bottom-8 left-8 text-white">
                        <h3 class="text-xl font-semibold mb-1 tracking-tight">BỘT TẠO PHỒNG</h3>
                        <p class="text-[9px] font-bold uppercase tracking-[0.2em] opacity-70">Phụ kiện đẳng cấp</p>
                    </div>
                </a>
            </div>
        </section>

        <!-- Product Grid Section -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-16 border-t border-black/5">
            <div class="mb-12">
                <h2 class="text-3xl font-light leading-tight text-center md:text-left">Sản Phẩm Mới Nhất</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-gutter gap-y-xl">
                <?php if (!empty($newProducts)): ?>
                    <?php foreach ($newProducts as $product): ?>
                        <!-- Product Card -->
                        <div class="group flex flex-col bg-white border border-black/5 hover:border-black/10 hover:shadow-[0_20px_40px_rgba(0,0,0,0.04)] transition-all duration-500 overflow-hidden">
                            <div class="relative aspect-[4/5] overflow-hidden bg-[#FBFBFB]">
                                <a href="./Product/pages/product_detail.php?id=<?php echo urlencode($product['id']); ?>" class="w-full h-full block">
                                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="<?php echo h(assetUrl($product['image'] ?? '')); ?>" alt="<?php echo h($product['name']); ?>"/>
                                </a>
                                
                                <!-- Badge -->
                                <?php 
                                $badge = badgeLabel($product['badge'] ?? ($product['quantity'] <= 0 ? 'out_of_stock' : '')); 
                                if ($badge): 
                                ?>
                                    <div class="absolute top-4 left-4 z-10">
                                        <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest <?php echo $badge === 'Sale' ? 'bg-error text-white' : 'bg-black text-white'; ?>">
                                            <?php echo h($badge); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <!-- Quick Action Button -->
                                <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out z-20">
                                    <button class="w-full bg-black text-white py-3 text-[11px] font-bold uppercase tracking-[0.2em] hover:bg-neutral-800 transition-colors btn-add-cart" data-id="<?php echo h($product['id']); ?>">
                                        Thêm vào giỏ
                                    </button>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-5 flex flex-col flex-grow">
                                <p class="text-[10px] font-bold text-black/40 uppercase tracking-[0.2em] mb-2 font-sans">
                                    <?php echo h($product['category_name'] ?? 'BST 1800'); ?>
                                </p>
                                <h3 class="text-sm font-semibold text-black leading-snug mb-3 group-hover:text-neutral-600 transition-colors line-clamp-2 min-h-[40px] font-sans">
                                    <a href="./Product/pages/product_detail.php?id=<?php echo urlencode($product['id']); ?>">
                                        <?php echo h($product['name']); ?>
                                    </a>
                                </h3>
                                <div class="mt-auto pt-3 border-t border-black/5 flex items-center justify-between font-sans">
                                    <span class="text-sm font-bold text-black tracking-tight">
                                        <?php echo formatPrice($product['sale_price'] ?? $product['price'] ?? 0); ?>
                                    </span>
                                    <span class="material-symbols-outlined text-black/20 group-hover:text-black transition-colors text-lg">arrow_forward</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full py-10 text-center">
                        <p class="font-body-md text-secondary">Hiện chưa có sản phẩm mới. Vui lòng quay lại sau.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="mt-12 text-center">
                <a href="./Product/product.php" 
                   class="inline-block border border-black px-12 py-4 text-[11px] font-bold uppercase tracking-[0.3em] hover:bg-black hover:text-white transition-all duration-500">
                    XEM TẤT CẢ SẢN PHẨM
                </a>
            </div>
        </section>

        <!-- About Us Section (The "Story") -->
        <section class="bg-primary text-white py-xl px-margin-desktop overflow-hidden border-t border-white/5">
            <div class="max-w-max-width mx-auto flex flex-col md:flex-row items-center gap-xl">
                <div class="flex-1 space-y-lg order-2 md:order-1">
                    <p class="font-label-md text-label-md uppercase tracking-[0.3em] text-secondary-fixed-dim">Di Sản 1800s</p>
                    <h2 class="font-display-lg text-headline-lg lg:text-4xl leading-tight italic font-light">"Không chỉ là tạo kiểu, đó là sự kế thừa phẩm chất."</h2>
                    <p class="font-body-lg text-body-lg opacity-80 leading-relaxed">Tại Quý Tộc 1800, chúng tôi tin rằng phong cách của một người đàn ông bắt đầu từ những chi tiết nhỏ nhất. Từng hũ sáp được tuyển chọn và cung cấp với tiêu chuẩn cao nhất, giúp bạn tự tin và khẳng định vị thế quý ông hiện đại thông qua những giá trị truyền thống.</p>
                    <div class="pt-md">
                        <a class="inline-flex items-center gap-base font-label-md text-label-md uppercase tracking-widest border-b border-white pb-1 group"
                            href="./about.php">
                            VỀ CHÚNG TÔI
                            <span class="material-symbols-outlined group-hover:translate-x-2 transition-transform">arrow_forward</span>
                        </a>
                    </div>
                </div>
                <div class="flex-1 order-1 md:order-2">
                    <div class="relative p-lg border border-white/10">
                        <img class="w-full aspect-[4/3] object-cover grayscale brightness-90 hover:grayscale-0 transition-all duration-700"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBk7eHnLOVpwkDxWS4ohvhmUxJdjSWg_U0tN5_ADGlQe3gRxgtooHNCiNiFhZ78qyDMj0cgG7GuOy2a8Xg_saXYQqP0cnoJGaRyQevTe7MLFt3uPD_0lSsAIH_waGDH21vwAr3NAEPzbg3oNB9xIOLj8FoZ2eR3OiX784RCOR9Trizq6ukmXIQlXDJ7SXCqhN-1aqXOBz3qd1MUL0LRvrBl6WnekzN9WGKmcIeq0gCjk8DOChHSslltzplI7Zvyy96QctgwG6sZNpiD"
                            alt="Quý Tộc 1800 Heritage" />
                        <div class="absolute -top-4 -right-4 w-32 h-32 border-t border-r border-white/20"></div>
                        <div class="absolute -bottom-4 -left-4 w-32 h-32 border-b border-l border-white/20"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter / Community Section -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-xl text-center">
            <div class="max-w-2xl mx-auto space-y-md">
                <h3 class="font-headline-md text-headline-md">Đăng ký nhận tin tức quý tộc</h3>
                <p class="font-body-md text-secondary">Nhận ngay ưu đãi 10% cho đơn hàng đầu tiên và cập nhật những xu
                    hướng tạo kiểu tóc mới nhất.</p>
                <form class="flex flex-col sm:flex-row gap-xs pt-md">
                    <input
                        class="flex-1 bg-surface-container border-0 border-b border-outline-variant focus:border-primary focus:ring-0 px-md py-4 font-body-md"
                        placeholder="Địa chỉ email của bạn" type="email" />
                    <button
                        class="bg-primary text-white px-xl py-4 font-label-md text-label-md uppercase tracking-widest hover:bg-opacity-90 transition-all"
                        type="submit">GỬI</button>
                </form>
            </div>
        </section>
    </main>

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
        window.SERVER_CART_COUNT = <?php echo (int) cart_count(); ?>;
    </script>
    <script src="<?php echo h(asset_versioned_url('./assets/js/auth.js')); ?>"></script>
    <script src="./assets/js/auth.security.enforcer.js"></script>
    <script src="<?php echo h(asset_versioned_url('./assets/js/auth.modal.bridge.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('./assets/js/store.js')); ?>"></script>
    <script src="<?php echo h(asset_versioned_url('./assets/js/ui.js')); ?>"></script>

    <script>
        // Cart and Auth logic integration
        (function () {
            const LOGIN_URL = <?php echo json_encode(app_rel_url('account/login.php')); ?>;

            function redirectToLogin() {
                const back = location.pathname + location.search + location.hash;
                location.href = LOGIN_URL + "?redirect=" + encodeURIComponent(back);
            }

            document.addEventListener("click", function (e) {
                const btn = e.target.closest(".btn-add-cart");
                if (!btn) return;

                e.preventDefault();
                if (!window.AUTH?.loggedIn) {
                    alert("Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng!");
                    redirectToLogin();
                    return;
                }

                const id = btn.dataset.id;
                if (!id) return;

                window.SVStore?.addToCart?.(id, 1);
                window.dispatchEvent(new CustomEvent("cart:changed"));
                window.SVUI?.updateCartCount?.();

                const prev = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = 'ĐÃ THÊM';
                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = prev;
                }, 900);
            });

            function updateCartBadge() {
                const counts = document.querySelectorAll(".cart-count");
                const count = window.SVUI?.getCartCount?.() || 0;
                counts.forEach(el => el.textContent = count);
            }
            window.addEventListener("cart:changed", updateCartBadge);
            window.addEventListener("storage", (e) => {
                if (e.key && e.key.startsWith("sv_cart_user_")) updateCartBadge();
            });
            // Initial update
            setTimeout(updateCartBadge, 500);
        })();
    </script>
</body>

</html>
