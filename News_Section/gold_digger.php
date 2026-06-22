<?php
require_once __DIR__ . '/../includes/common.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sáp Vuốt Tóc By Vilain Gold Digger – Giữ nếp mạnh, không bóng</title>
    <link
      rel="stylesheet"
      href="../bootstrap-4.6.2-dist/css/bootstrap.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="../fontawesome-free-6.7.2-web/css/all.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link
      rel="stylesheet"
      href="../assets/css/normalize.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="../assets/css/base.css" />
    <link rel="stylesheet" href="../News_Section/style.css" />

    <style>
      :root {
        --text: #222;
        --muted: #777;
        --line: #e6e6e6;
        --link: #1a73e8;
        --black: #000;
      }
      .container-section {
        max-width: 100%;
        margin: 0;
        padding: 0;
      }
      .article-title {
        font-size: 26px;
        line-height: 1.3;
        margin: 0 0 8px;
        font-weight: 700;
      }
      .meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 13px;
        color: var(--muted);
        margin-bottom: 16px;
      }
      .meta .sep {
        color: #ccc;
      }
      .rte p {
        margin: 14px 0;
      }
      .rte img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
      }
      .share {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: var(--muted);
        margin-top: 18px;
      }
      .share .icons {
        display: flex;
        gap: 8px;
      }
      .share a {
        display: inline-flex;
        width: 28px;
        height: 28px;
        border: 1px solid #ccc;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: #444;
      }
      .prevnext {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: var(--muted);
        margin: 14px 0;
      }
      .prevnext a {
        color: #666;
        text-decoration: none;
      }
      .prevnext a:hover {
        color: #000;
        text-decoration: underline;
      }
      hr {
        border: 0;
        border-top: 1px solid var(--line);
        margin: 22px 0;
      }
      .section-title {
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #333;
        margin: 0 0 14px;
        text-transform: uppercase;
      }
      .comment {
        display: flex;
        gap: 12px;
        padding: 14px 0;
        border-top: 1px solid var(--line);
      }
      .comment:first-of-type {
        border-top: 0;
      }
      .avatar {
        width: 48px;
        height: 48px;
        border-radius: 4px;
        overflow: hidden;
        flex: 0 0 48px;
      }
      .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
      }
      .c-body {
        flex: 1;
      }
      .c-meta {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 6px;
      }
      .c-meta .name {
        color: #333;
        font-weight: 600;
      }
      label {
        display: block;
        font-size: 13px;
        color: #333;
        margin-bottom: 6px;
      }
      .form-group {
        margin-bottom: 14px;
      }
      .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 2px;
        font: inherit;
      }
      textarea.form-control {
        min-height: 120px;
        resize: vertical;
      }
      .btn-class {
        display: inline-block;
        padding: 10px 18px;
        background: var(--black);
        color: #fff;
        border: 0;
        cursor: pointer;
        font-weight: 700;
      }
      .btn-class:hover {
        opacity: 0.9;
      }

      /* Breadcrumb */
      .bread-crumb {
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        background: transparent;
      }
      .breadcrumb {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        background: transparent !important;
      }
      .breadcrumb li {
        color: #666;
        display: flex;
        align-items: center;
      }
      .bread-crumb .breadcrumb a {
        color: #000;
        text-decoration: none;
        font-weight: 600;
      }
      .bread-crumb .breadcrumb a:hover {
        text-decoration: underline;
        color: #000;
      }
      .bread-crumb .breadcrumb li:last-child strong span {
        text-decoration: none;
        cursor: default;
      }
      .article-title a {
        color: #000;
      }
      /* 30/70 layout */
      @media (min-width: 992px) {
        .col-30 {
          flex: 0 0 30%;
          max-width: 30%;
        }
        .col-70 {
          flex: 0 0 70%;
          max-width: 70%;
        }
      }
      .sidebar-pad {
        padding-right: 24px;
      }
      .content-pad {
        padding-left: 24px;
      }
      @media (max-width: 767.98px) {
        /* Ẩn cả khối search bên trái cho rộng */
        .header-left,
        .search-bar {
          display: none !important;
        }

        /* Header: chỉ còn logo + giỏ hàng trên 1 hàng */
        .header-main {
          display: flex !important;
          align-items: center !important;
          justify-content: space-between !important;
          padding: 8px 10px !important;
          gap: 8px !important;
        }

        /* Logo: giới hạn RÕ bề ngang, auto co theo, không tràn */
        .header-center {
          flex: 0 0 auto;
          max-width: 40% !important; /* nếu vẫn to, giảm xuống 35% */
          overflow: hidden;
        }
        .header-center .logo img {
          max-width: 120px !important; /* chỉnh 70–90 tuỳ mắt */
          height: auto !important;
          display: block;
        }

        /* Giỏ hàng: luôn thấy full bên phải */
        .header-right {
          flex: 0 0 auto;
        }
        .header-right .cart-link {
          display: inline-flex !important;
          align-items: center;
          gap: 4px;
          padding: 4px 6px !important;
          margin: 0 !important;
          font-size: 12px !important;
          white-space: nowrap !important;
        }
        .header-right .cart-link i {
          font-size: 15px !important;
        }
      }
    </style>
      <link rel="stylesheet" href="../assets/css/clean-styles.css" />
</head>
<body class="bg-background text-on-background antialiased min-h-screen flex flex-col">
    <div class="grain-overlay"></div>

    <!-- TopNavBar -->
    <nav class="w-full top-0 sticky z-40 bg-surface border-b border-tertiary-fixed" id="main-nav">
        <div class="flex justify-between items-center px-margin-desktop py-[20px] max-w-max-width mx-auto">
            <!-- Brand Logo -->
            <a class="font-display-lg text-2xl tracking-tighter text-primary" href="../index.php">
                <img src="../assets/images/logo.jpg" alt="Quý Tộc 1800 Logo" class="h-8 w-auto" />
            </a>
            <!-- Navigation Links -->
            <div class="hidden md:flex gap-lg items-center">
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../index.php">TRANG CHỦ</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../Product/product.php">SẢN PHẨM</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../about.php">GIỚI THIỆU</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-primary border-b-2 border-primary pb-2 transition-all"
                    href="../news.php">TIN TỨC</a>
                <a class="font-label-md text-label-md uppercase tracking-widest text-secondary hover:text-primary pb-2 transition-all"
                    href="../contact.php">LIÊN HỆ</a>
            </div>
            <!-- Trailing Actions -->
            <div class="flex items-center gap-md">
                <form action="../Product/product.php" method="get" class="relative hidden sm:block">
                    <input name="q"
                        class="w-[250px] bg-transparent border-b border-outline-variant focus:border-primary focus:ring-0 text-sm py-1 pr-8 placeholder:text-secondary-fixed-dim font-label-sm"
                        placeholder="Tìm kiếm..." type="text" />
                    <button type="submit" class="absolute right-0 top-1/2 -translate-y-1/2 text-secondary text-lg">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
                <a href="../cart.php" class="relative hover:opacity-70 transition-opacity">
                    <span class="material-symbols-outlined text-primary">shopping_cart</span>
                    <span
                        class="absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center cart-count">0</span>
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

    <main class="flex-1">
        <!-- Breadcrumb -->
        <section class="max-w-max-width mx-auto px-margin-desktop py-4 border-b border-black/5">
            <div class="flex items-center gap-2 text-[11px] font-label-sm uppercase tracking-widest text-secondary">
                <a href="../index.php" class="hover:text-primary transition-colors">Trang chủ</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <a href="../news.php" class="hover:text-primary transition-colors">Tin tức</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary">Chi tiết bài viết</span>
            </div>
        </section>
<div class="container mt-5 px-3 px-md-4 px-lg-5">
      <div class="row">
        <!-- Sidebar -->
        <div class="col-12 col-lg-4 col-30 sidebar-pad">
          <style>
            .sidebar-box {
              width: 100%;
              padding: 0 20px;
            }
            .sidebar-box .loop-blog {
              padding: 12px 0;
              border-bottom: 1px dashed #e9e9e9;
            }
            .sidebar-box .loop-blog:last-child {
              border-bottom: none;
            }
            .sidebar-box .name-right h3 {
              font-size: 16px;
              line-height: 1.4;
              margin: 0 0 6px;
            }
            .sidebar-box .date {
              font-size: 13px;
              color: #999;
            }
            .banner_blogs .widget {
              margin-top: 16px;
            }
            .banner_blogs img {
              max-width: 100%;
              height: auto;
              display: block;
              border-radius: 6px;
            }
            @media (min-width: 992px) {
              .sidebar-box {
                padding: 0 24px;
              }
            }
          </style>

          <aside class="blog_hai left left-content sidebar-box">
            <div class="blog-aside aside-item">
              <div>
                <div class="aside-title">
                  <h2  class="title-head inline-clean-47">
                    <span
                      ><a href="../news.php" title="Bài viết mới nhất"
                        >Bài viết mới nhất</a
                      ></span
                    >
                  </h2>
                </div>

                <div class="aside-content">
                  <div class="blog-list blog-image-list">
                    <div class="loop-blog">
                      <div class="name-right">
                        <h3>
                          <a
                            href="../News_Section/gold_digger.php"
                            target="_blank"
                          >
                            Sáp Vuốt Tóc By Vilain Gold Digger – Giữ nếp mạnh,
                            không bóng
                          </a>
                        </h3>
                        <div class="date">29/09/2025</div>
                      </div>
                    </div>

                    <div class="loop-blog">
                      <div class="name-right">
                        <h3>
                          <a href="../News_Section/tutorial.php"
                            >Hướng dẫn sử dụng sáp vuốt tóc đúng cách</a
                          >
                        </h3>
                        <div class="date">29/09/2025</div>
                      </div>
                    </div>

                    <div class="loop-blog">
                      <div class="name-right">
                        <h3>
                          <a href="../News_Section/hint.php"
                            >Gợi ý loại sáp vuốt tóc nam tốt nhất nên dùng thử
                            một lần trong đời</a
                          >
                        </h3>
                        <div class="date">29/09/2025</div>
                      </div>
                    </div>

                    <div class="loop-blog">
                      <div class="name-right">
                        <h3>
                          <a href="../News_Section/maintenance.php"
                            >Cách bảo quản sáp vuốt tóc để dùng lâu và hiệu
                            quả</a
                          >
                        </h3>
                        <div class="date">29/09/2025</div>
                      </div>
                    </div>

                    <div class="loop-blog">
                      <div class="name-right">
                        <h3>
                          <a href="../News_Section/distinguish.php"
                            >Cách phân biệt sáp vuốt tóc thật và giả</a
                          >
                        </h3>
                        <div class="date">29/09/2025</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Banners -->
            <div class="banner_blogs d-none d-md-block">
              <div class="widget banner-sidebar-1">
                <a href="#" title="Banner blog 1">
                  <img
                    loading="lazy"
                    src="../assets/images/bray.png"
                    alt="THE MAN"
                  />
                </a>
              </div>
              <div class="widget banner-sidebar-2">
                <a href="#" title="Banner blog 2">
                  <img
                    loading="lazy"
                    src="../assets/images/ship.jpg"
                    alt="THE MAN"
                  />
                </a>
              </div>
            </div>
          </aside>
        </div>

        <!-- Bài viết -->
        <div class="col-12 col-lg-8 col-70 content-pad mb-3">
          <div class="container-section">
            <h1 class="article-title">
              <a href="#"
                >Sáp Vuốt Tóc By Vilain Gold Digger – Giữ nếp mạnh, không
                bóng</a
              >
            </h1>
            <div class="meta">
              <div>Đăng ngày&nbsp;29/09/2025</div>
              <span class="sep">•</span>
              <div>bởi <strong>Nobility</strong></div>
            </div>

            <div class="rte">
              <p>
                By Vilain Gold Digger là dòng sáp cao cấp đến từ Đan Mạch, nổi
                bật với khả năng giữ nếp siêu mạnh (Strong Hold) và độ bóng 0%
                cho mái tóc tự nhiên. Sản phẩm phù hợp cho mọi kiểu tóc từ
                Undercut, Side Part, đến Pompadour, giúp anh em tự tin cả ngày
                dài.
              </p>
              <p>
                <img
                  src="../assets/images/1616406786-by-vilain-gold-digger-02.jpg"
                  alt="Sáp vuốt tóc By Vilain Gold Digger"
                />
              </p>
              <p>
                Sáp có chất sáp mềm mịn, dễ đánh tan trong lòng bàn tay, không
                để lại cặn trắng khi vuốt lên tóc. Hương thơm nhẹ nhàng, sang
                trọng, giúp người dùng cảm thấy dễ chịu suốt cả ngày.
              </p>
              <p>
                Gold Digger đặc biệt được các barber chuyên nghiệp tin dùng vì
                khả năng giữ form tóc ổn định ngay cả trong điều kiện thời tiết
                ẩm nóng. Khi cần làm mới kiểu tóc, chỉ cần dùng lược hoặc tay
                vuốt lại là tóc lập tức trở về dáng cũ.
              </p>
              <p>
                Nếu bạn đang tìm một loại sáp vừa mạnh mẽ vừa tự nhiên, không
                bóng nhờn và dễ gội rửa — By Vilain Gold Digger chính là lựa
                chọn hoàn hảo.
              </p>
            </div>

            <div class="prevnext">
              <div>
                ←
                <a href="../News_Section/distinguish.php">Bài viết trước</a>
              </div>
              <div>
                <a href="../News_Section/tutorial.php">Bài viết sau</a>
                →
              </div>
            </div>

            <hr />

            <h3 class="section-title">Ý kiến bạn đọc</h3>
            <div class="comment">
              <div class="avatar">
                <img src="../assets/images/cm1.png" alt="avatar" />
              </div>
              <div class="c-body">
                <div class="c-meta">
                  Đăng ngày 11/02/2025 · bởi <span class="name">An</span>
                </div>
                <div class="c-text">
                  Sản phẩm rất tốt, giữ nếp cả ngày luôn!
                </div>
              </div>
            </div>

            <div class="comment">
              <div class="avatar">
                <img src="../assets/images/cm2.png" alt="avatar" />
              </div>
              <div class="c-body">
                <div class="c-meta">
                  Đăng ngày 09/02/2025 · bởi <span class="name">Long</span>
                </div>
                <div class="c-text">
                  Dễ gội rửa và mùi thơm dễ chịu, đáng tiền.
                </div>
              </div>
            </div>

            <hr />
            <h3 class="section-title">Để lại ý kiến</h3>
            <form method="post" action="#" accept-charset="UTF-8">
              <div class="form-group">
                <label>Tên của bạn</label>
                <input
                  type="text"
                  class="form-control"
                  placeholder="John Doe"
                  required
                />
              </div>
              <div class="form-group">
                <label>Địa chỉ email</label>
                <input
                  type="email"
                  class="form-control"
                  placeholder="email@bizweb.com"
                  required
                />
              </div>
              <div class="form-group">
                <label>Ý kiến của bạn</label>
                <textarea class="form-control" required></textarea>
              </div>
              <button class="btn-class" type="submit">Bình luận</button>
            </form>
          </div>
        </div>
      </div>
    </div>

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

<script src="../assets/js/auth.js"></script>
<script src="../assets/js/auth.modal.bridge.js"></script>

<script src="../assets/js/products.seed.js"></script>
<script src="../assets/js/store.js"></script>
<script src="../assets/js/ui.js"></script>
<script src="../assets/js/products.app.js"></script>


<script>
  // popup chia sẻ dạng desktop
  function winOpen(url){
    var width=575, height=400;
    var left=(window.innerWidth/2 - width/2);
    var top=(window.innerHeight/2 - height/2);
    var opts='status=1,resizable=yes,width='+width+',height='+height+',top='+top+',left='+left;
    var win=window.open(url,'',opts); if(win) win.focus(); return win;
  }
  if (window.innerWidth > 767) {
    document.querySelectorAll('.share a').forEach(function(a){
      a.addEventListener('click', function(e){ e.preventDefault(); winOpen(this.href); });
    });
  }
</script>
        <script src="../assets/js/auth.kick.guard.js"></script>
<script src="../assets/js/jquery.slim.min.js" crossorigin="anonymous"></script>
<script src="../assets/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>

