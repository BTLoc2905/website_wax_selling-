<?php
require_once __DIR__ . '/includes/common.php';
$user = current_user();
?>
<!DOCTYPE html>
<html class="light" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Tin Tức | QUÝ TỘC 1800</title>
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
            <!-- Brand Logo -->
            <a class="font-display-lg text-2xl tracking-tighter text-primary" href="./index.php">
                <img src="./assets/images/logo.jpg" alt="Quý Tộc 1800 Logo" class="h-8 w-auto" />
            </a>
            <!-- Navigation Links -->
            <div class="hidden md:flex gap-lg items-center">
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="./index.php">TRANG CHỦ</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="./Product/product.php">SẢN PHẨM</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="./about.php">GIỚI THIỆU</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-primary border-b-2 border-primary pb-2 transition-all"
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
                    <span class="absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center cart-count">0</span>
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
                <span class="text-primary">Tin tức</span>
            </div>
        </section>

        <!-- News Content Section -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-16">
            <div class="flex flex-col lg:flex-row gap-12">

                <!-- Main Content (70%) -->
                <div class="flex-1 lg:w-0">
                    <!-- Section Header -->
                    <div class="mb-10 pb-4 border-b border-black/10">
                        <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-black/40 mb-2">Cập nhật mới nhất</p>
                        <h2 class="text-2xl font-light">Tất Cả Bài Viết</h2>
                    </div>

                    <!-- Article List -->
                    <div class="space-y-8">

                        <!-- Article 1 -->
                        <article class="group flex flex-col sm:flex-row gap-6 bg-white border border-black/5 hover:border-black/15 hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 overflow-hidden">
                            <a href="./News_Section/gold_digger.php" target="_blank"
                                class="flex-none w-full sm:w-48 h-48 overflow-hidden bg-surface-container">
                                <img loading="lazy" src="./assets/images/OIP.webp"
                                    alt="Sáp Vuốt Tóc By Vilain Gold Digger"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            </a>
                            <div class="flex flex-col justify-between p-5 flex-1">
                                <div>
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Đăng ngày 29/09/2025</span>
                                        <span class="text-black/20">·</span>
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Nobility</span>
                                    </div>
                                    <h3 class="text-base font-semibold leading-snug mb-3 group-hover:text-secondary transition-colors">
                                        <a href="./News_Section/gold_digger.php" target="_blank">
                                            Sáp Vuốt Tóc By Vilain Gold Digger – Giữ nếp mạnh, không bóng
                                        </a>
                                    </h3>
                                    <p class="text-sm text-secondary leading-relaxed line-clamp-3">
                                        By Vilain Gold Digger là dòng sáp cao cấp đến từ Đan Mạch, nổi bật với khả năng giữ nếp siêu mạnh (Strong Hold) và độ bóng 0% cho mái tóc tự nhiên. Sản phẩm phù hợp cho mọi kiểu tóc từ Undercut, Side Part, đến Pompadour, giúp anh em tự tin cả ngày dài.
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <a href="./News_Section/gold_digger.php" target="_blank"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-widest border-b border-black pb-0.5 hover:opacity-50 transition-opacity">
                                        Xem chi tiết
                                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>

                        <!-- Article 2 -->
                        <article class="group flex flex-col sm:flex-row gap-6 bg-white border border-black/5 hover:border-black/15 hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 overflow-hidden">
                            <a href="./News_Section/tutorial.php" target="_blank"
                                class="flex-none w-full sm:w-48 h-48 overflow-hidden bg-surface-container">
                                <img loading="lazy" src="./assets/images/huong_dan.jpg"
                                    alt="Hướng dẫn sử dụng sáp vuốt tóc"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            </a>
                            <div class="flex flex-col justify-between p-5 flex-1">
                                <div>
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Đăng ngày 29/09/2025</span>
                                        <span class="text-black/20">·</span>
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Nobility</span>
                                    </div>
                                    <h3 class="text-base font-semibold leading-snug mb-3 group-hover:text-secondary transition-colors">
                                        <a href="./News_Section/tutorial.php" target="_blank">
                                            Hướng dẫn sử dụng sáp vuốt tóc đúng cách
                                        </a>
                                    </h3>
                                    <p class="text-sm text-secondary leading-relaxed line-clamp-3">
                                        Để có một kiểu tóc đẹp và giữ nếp lâu, việc sử dụng sáp đúng cách rất quan trọng. Lấy một lượng sáp vừa đủ, xoa đều ra lòng bàn tay, sau đó vuốt từ chân tóc đến ngọn để tạo form mong muốn. Hãy nhớ rằng dùng quá nhiều sáp có thể khiến tóc bết dính. Xem ngay hướng dẫn chi tiết để tối ưu hiệu quả tạo kiểu!
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <a href="./News_Section/tutorial.php" target="_blank"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-widest border-b border-black pb-0.5 hover:opacity-50 transition-opacity">
                                        Xem chi tiết
                                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>

                        <!-- Article 3 -->
                        <article class="group flex flex-col sm:flex-row gap-6 bg-white border border-black/5 hover:border-black/15 hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 overflow-hidden">
                            <a href="./News_Section/hint.php" target="_blank"
                                class="flex-none w-full sm:w-48 h-48 overflow-hidden bg-surface-container">
                                <img loading="lazy" src="./assets/images/dung1lan.jpg"
                                    alt="Gợi ý loại sáp vuốt tóc nam nên dùng thử"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            </a>
                            <div class="flex flex-col justify-between p-5 flex-1">
                                <div>
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Đăng ngày 29/09/2025</span>
                                        <span class="text-black/20">·</span>
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Nobility</span>
                                    </div>
                                    <h3 class="text-base font-semibold leading-snug mb-3 group-hover:text-secondary transition-colors">
                                        <a href="./News_Section/hint.php" target="_blank">
                                            Gợi ý loại sáp vuốt tóc nam tốt nhất nên dùng thử một lần trong đời
                                        </a>
                                    </h3>
                                    <p class="text-sm text-secondary leading-relaxed line-clamp-3">
                                        Trên thị trường có rất nhiều loại sáp với chất lượng và mức giá khác nhau. Tuy nhiên, một số dòng sáp cao cấp như By Vilain Gold Digger, Clay Wax hay Morris Motley luôn được giới trẻ ưa chuộng nhờ khả năng giữ nếp mạnh mẽ, mùi hương dễ chịu và không gây bết dính.
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <a href="./News_Section/hint.php" target="_blank"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-widest border-b border-black pb-0.5 hover:opacity-50 transition-opacity">
                                        Xem chi tiết
                                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>

                        <!-- Article 4 -->
                        <article class="group flex flex-col sm:flex-row gap-6 bg-white border border-black/5 hover:border-black/15 hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 overflow-hidden">
                            <a href="./News_Section/maintenance.php" target="_blank"
                                class="flex-none w-full sm:w-48 h-48 overflow-hidden bg-surface-container">
                                <img loading="lazy" src="./assets/images/cach_bao_quan.jpg"
                                    alt="Cách bảo quản sáp vuốt tóc"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            </a>
                            <div class="flex flex-col justify-between p-5 flex-1">
                                <div>
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Đăng ngày 29/09/2025</span>
                                        <span class="text-black/20">·</span>
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Nobility</span>
                                    </div>
                                    <h3 class="text-base font-semibold leading-snug mb-3 group-hover:text-secondary transition-colors">
                                        <a href="./News_Section/maintenance.php" target="_blank">
                                            Cách bảo quản sáp vuốt tóc để dùng lâu và hiệu quả
                                        </a>
                                    </h3>
                                    <p class="text-sm text-secondary leading-relaxed line-clamp-3">
                                        Để sáp luôn giữ được chất lượng, anh em nên bảo quản sản phẩm nơi khô ráo, thoáng mát, tránh ánh nắng trực tiếp và nhiệt độ quá cao. Sau khi sử dụng, hãy đóng chặt nắp hộp để tránh sáp bị khô hoặc bay mùi. Với cách bảo quản đúng, một hộp sáp có thể dùng được rất lâu.
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <a href="./News_Section/maintenance.php" target="_blank"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-widest border-b border-black pb-0.5 hover:opacity-50 transition-opacity">
                                        Xem chi tiết
                                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>

                        <!-- Article 5 -->
                        <article class="group flex flex-col sm:flex-row gap-6 bg-white border border-black/5 hover:border-black/15 hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 overflow-hidden">
                            <a href="./News_Section/distinguish.php" target="_blank"
                                class="flex-none w-full sm:w-48 h-48 overflow-hidden bg-surface-container">
                                <img loading="lazy" src="./assets/images/phan_biet.jpg"
                                    alt="Cách phân biệt sáp vuốt tóc thật và giả"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            </a>
                            <div class="flex flex-col justify-between p-5 flex-1">
                                <div>
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Đăng ngày 29/09/2025</span>
                                        <span class="text-black/20">·</span>
                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-black/40">Nobility</span>
                                    </div>
                                    <h3 class="text-base font-semibold leading-snug mb-3 group-hover:text-secondary transition-colors">
                                        <a href="./News_Section/distinguish.php" target="_blank">
                                            Cách phân biệt sáp vuốt tóc thật và giả
                                        </a>
                                    </h3>
                                    <p class="text-sm text-secondary leading-relaxed line-clamp-3">
                                        Trên thị trường hiện nay xuất hiện rất nhiều loại sáp vuốt tóc kém chất lượng. Để phân biệt sáp thật và giả, anh em cần chú ý đến bao bì, tem chống giả, mùi hương và chất sáp bên trong. Sáp chính hãng thường có mùi dịu nhẹ, chất sáp mịn và dễ tan khi xoa đều.
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <a href="./News_Section/distinguish.php" target="_blank"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-widest border-b border-black pb-0.5 hover:opacity-50 transition-opacity">
                                        Xem chi tiết
                                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>

                    </div>
                    <!-- End Article List -->
                </div>

                <!-- Sidebar (30%) -->
                <aside class="lg:w-72 flex-none">
                    <!-- Latest Posts Widget -->
                    <div class="mb-8">
                        <div class="pb-3 mb-5 border-b border-black/10">
                            <h3 class="text-sm font-bold uppercase tracking-widest text-primary">Bài viết mới nhất</h3>
                        </div>
                        <div class="space-y-4">

                            <div class="pb-4 border-b border-black/5">
                                <a href="./News_Section/gold_digger.php" target="_blank"
                                    class="text-sm font-medium leading-snug text-primary hover:text-secondary transition-colors block mb-1">
                                    Sáp Vuốt Tóc By Vilain Gold Digger – Giữ nếp mạnh, không bóng
                                </a>
                                <span class="text-[11px] text-secondary uppercase tracking-wider">29/09/2025</span>
                            </div>

                            <div class="pb-4 border-b border-black/5">
                                <a href="./News_Section/tutorial.php"
                                    class="text-sm font-medium leading-snug text-primary hover:text-secondary transition-colors block mb-1">
                                    Hướng dẫn sử dụng sáp vuốt tóc đúng cách
                                </a>
                                <span class="text-[11px] text-secondary uppercase tracking-wider">29/09/2025</span>
                            </div>

                            <div class="pb-4 border-b border-black/5">
                                <a href="./News_Section/hint.php"
                                    class="text-sm font-medium leading-snug text-primary hover:text-secondary transition-colors block mb-1">
                                    Gợi ý loại sáp vuốt tóc nam tốt nhất nên dùng thử một lần trong đời
                                </a>
                                <span class="text-[11px] text-secondary uppercase tracking-wider">29/09/2025</span>
                            </div>

                            <div class="pb-4 border-b border-black/5">
                                <a href="./News_Section/maintenance.php"
                                    class="text-sm font-medium leading-snug text-primary hover:text-secondary transition-colors block mb-1">
                                    Cách bảo quản sáp vuốt tóc để dùng lâu và hiệu quả
                                </a>
                                <span class="text-[11px] text-secondary uppercase tracking-wider">29/09/2025</span>
                            </div>

                            <div class="pb-4">
                                <a href="./News_Section/distinguish.php"
                                    class="text-sm font-medium leading-snug text-primary hover:text-secondary transition-colors block mb-1">
                                    Cách phân biệt sáp vuốt tóc thật và giả
                                </a>
                                <span class="text-[11px] text-secondary uppercase tracking-wider">29/09/2025</span>
                            </div>

                        </div>
                    </div>

                    <!-- Banner Sidebar 1 -->
                    <div class="mb-6">
                        <a href="#" class="block overflow-hidden group">
                            <img loading="lazy" src="./assets/images/bray.png" alt="THE MAN"
                                class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-500 border border-black/5" />
                        </a>
                    </div>

                    <!-- Banner Sidebar 2 -->
                    <div class="mb-6">
                        <a href="#" class="block overflow-hidden group">
                            <img loading="lazy" src="./assets/images/ship.jpg" alt="THE MAN"
                                class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-500 border border-black/5" />
                        </a>
                    </div>

                    <!-- CTA Widget -->
                    <div class="bg-primary text-white p-6">
                        <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-white/60 mb-3">Ưu đãi</p>
                        <h4 class="text-lg font-light mb-3 leading-tight">Đăng ký nhận tin, giảm ngay 10%</h4>
                        <a href="./contact.php"
                            class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-widest border-b border-white/50 pb-0.5 hover:border-white transition-colors">
                            Liên hệ ngay
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                </aside>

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

