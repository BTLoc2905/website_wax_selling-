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
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="<?php echo h(asset_versioned_url('../bootstrap-4.6.2-dist/css/bootstrap.css')); ?>" />
    <link rel="stylesheet" href="<?php echo h(asset_versioned_url('../fontawesome-free-6.7.2-web/css/all.min.css')); ?>" />
    <style>
      body { margin:0; min-height:100vh; display:grid; place-items:center; font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif; background:#f4f6f8; }
      .box { width:min(520px,95vw); background:#fff; border-radius:20px; box-shadow:0 18px 50px rgba(15,23,42,.08); padding:32px; }
      h1 { margin:0 0 12px; font-size:28px; }
      .subtitle { color:#556170; margin-bottom:24px; }
      .form-control { border-radius:12px; }
      .btn-primary { border-radius:12px; padding:12px 18px; }
      .alert { border-radius:12px; }
      .footer-link { color:#0d6efd; text-decoration:none; }
    </style>
</head>
<body>
    <section class="box">
        <a href="../index.php" class="d-inline-flex align-items-center mb-3 text-decoration-none text-dark"><i class="fa-solid fa-chevron-left me-2"></i>Trở về</a>
        <h1>Đăng nhập</h1>
        <p class="subtitle">Đăng nhập để sử dụng giỏ hàng, đặt hàng và quản lý thông tin giao hàng.</p>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo h($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" novalidate>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo old('email'); ?>" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required />
            </div>
            <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
        </form>
        <p class="mt-3">Chưa có tài khoản? <a href="register.php" class="footer-link">Đăng ký ngay</a>.</p>
    </section>
</body>
</html>
