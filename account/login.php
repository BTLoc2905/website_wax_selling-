<?php
require_once __DIR__ . '/../includes/common.php';
$errors = pop_flash_messages();
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '../index.php';
if ($redirect !== '' && strpos($redirect, '/') !== 0 && !preg_match('#^[a-zA-Z][a-zA-Z0-9+.-]*://#', $redirect) && strpos($redirect, '../') !== 0 && strpos($redirect, './') !== 0) {
    $redirect = '../' . ltrim($redirect, './');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }
    if ($password === '') {
        $errors[] = 'Vui lòng nhập mật khẩu.';
    }

    if (empty($errors)) {
        $user = db_fetch_one_prepared('SELECT id, full_name, email, password_hash, phone, street_address, ward, district, city_province, address, status FROM users WHERE email = ? LIMIT 1', 's', [$email]);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Thông tin đăng nhập không đúng.';
        } elseif (($user['status'] ?? 'active') !== 'active') {
            $errors[] = 'Tài khoản của bạn đang bị khóa. Vui lòng liên hệ quản trị.';
        } else {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'name' => $user['full_name'],
                'email' => $user['email'],
                'phone' => $user['phone'] ?? '',
                'street_address' => $user['street_address'] ?? '',
                'ward' => $user['ward'] ?? '',
                'district' => $user['district'] ?? '',
                'city_province' => $user['city_province'] ?? '',
                'address' => $user['address'] ?? '',
            ];
            redirect($redirect);
        }
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng nhập | Quý Tộc 1800</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css" />
    <style>
        :root { --soft-cream: #FDFBF7; }
        body { background-color: var(--soft-cream); font-family: 'Inter', sans-serif; color: #1a1c1c; }
        .font-sans { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        html { scroll-behavior: smooth; }
        .grain-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 50; opacity: 0.03;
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
                        "DEFAULT": "0px", "lg": "0px", "xl": "0px", "full": "9999px"
                    },
                    "spacing": {
                        "lg": "48px", "sm": "12px", "max-width": "1440px",
                        "margin-mobile": "16px", "xl": "80px", "margin-desktop": "64px",
                        "gutter": "24px", "xs": "4px", "base": "8px", "md": "24px"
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
<body class="bg-background text-on-background antialiased min-h-screen flex flex-col">
    <div class="grain-overlay"></div>

    <!-- Top Brand Bar -->
    <div class="border-b border-outline-variant bg-surface">
        <div class="max-w-max-width mx-auto px-margin-desktop py-5 flex items-center justify-between">
            <a href="../index.php" class="flex items-center gap-2 group">
                <img src="../assets/images/logo.jpg" alt="Quý Tộc 1800 Logo" class="h-8 w-auto" />
            </a>
            <a href="../index.php" class="inline-flex items-center gap-2 border border-black/20 px-5 py-2 text-[10px] font-bold uppercase tracking-[0.15em] text-secondary hover:bg-black hover:text-white hover:border-black transition-all duration-300">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Trở về trang chủ
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex items-center justify-center px-4 py-16">
        <div class="w-full max-w-[480px]">

            <!-- Header -->
            <div class="mb-10">
                <p class="text-[10px] font-bold uppercase tracking-[0.35em] text-secondary mb-3">Tài khoản</p>
                <h1 class="text-3xl font-light tracking-tight text-primary mb-2">Đăng nhập</h1>
                <p class="text-secondary text-sm leading-relaxed">Đăng nhập để sử dụng giỏ hàng, đặt hàng và quản lý thông tin giao hàng.</p>
            </div>

            <!-- Error Messages -->
            <?php if (!empty($errors)): ?>
                <div class="mb-6 border border-error/30 bg-error-container/40 px-4 py-3">
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-error text-base mt-0.5">error</span>
                        <ul class="text-sm text-on-error-container space-y-0.5">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo h($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="post" novalidate class="space-y-5">
                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-widest text-primary mb-2">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary text-base">mail</span>
                        <input
                            type="email"
                            name="email"
                            value="<?php echo old('email'); ?>"
                            required
                            placeholder="example@email.com"
                            class="w-full pl-10 pr-4 py-3 bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-0 text-sm text-on-surface placeholder:text-secondary-fixed-dim transition-colors"
                        />
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-widest text-primary mb-2">Mật khẩu</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary text-base">lock</span>
                        <input
                            type="password"
                            name="password"
                            id="passwordInput"
                            required
                            placeholder="••••••••"
                            class="w-full pl-10 pr-12 py-3 bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-0 text-sm text-on-surface placeholder:text-secondary-fixed-dim transition-colors"
                        />
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-base" id="eyeIcon">visibility</span>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full bg-primary text-white py-3 text-[11px] font-bold uppercase tracking-[0.2em] hover:bg-primary/90 active:scale-[0.99] transition-all flex items-center justify-center gap-2"
                    >
                        <span class="material-symbols-outlined text-base">login</span>
                        Đăng nhập
                    </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="flex items-center gap-4 my-8">
                <div class="flex-1 h-px bg-outline-variant"></div>
                <span class="text-xs text-secondary uppercase tracking-widest">hoặc</span>
                <div class="flex-1 h-px bg-outline-variant"></div>
            </div>

            <!-- Register Link -->
            <div class="text-center">
                <p class="text-sm text-secondary mb-3">Chưa có tài khoản?</p>
                <a
                    href="register.php"
                    class="inline-flex items-center gap-2 border border-primary text-primary px-8 py-3 text-[11px] font-bold uppercase tracking-[0.2em] hover:bg-primary hover:text-white transition-all"
                >
                    <span class="material-symbols-outlined text-base">person_add</span>
                    Đăng ký ngay
                </a>
            </div>
        </div>
    </div>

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
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="../Product/product.php">Sản phẩm nổi bật</a></li>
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
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./login.php">Đăng nhập tài khoản</a></li>
                                <li class="li_menu"><a class="text-sm text-white/70 hover:text-white transition-colors" href="./register.php">Đăng ký tài khoản</a></li>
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
                            <li><a class="text-sm text-white/50 hover:text-white transition-colors uppercase tracking-wider" href="../Product/product.php" title="Sản phẩm">Sản phẩm</a></li>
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

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>
