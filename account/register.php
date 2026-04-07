<?php
require_once __DIR__ . '/../includes/common.php';
$errors = [];
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '../index.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim(strtolower($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $streetAddress = trim($_POST['street_address'] ?? '');
    $ward = trim($_POST['ward'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $cityProvince = trim($_POST['city_province'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!preg_match('/^[A-Za-zÀ-ỹ\s]{2,50}$/u', $fullname)) {
        $errors[] = 'Họ tên chỉ gồm chữ và khoảng trắng, từ 2 đến 50 ký tự.';
    }

    if (empty($email)) {
        $errors[] = 'Email không được để trống';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ';
    }

    if (!preg_match('/^(03|05|07|08|09)[0-9]{8}$/', $phone)) {
        $errors[] = 'Số điện thoại không hợp lệ (ví dụ: 0901234567).';
    }

    if ($streetAddress === '') {
        $errors[] = 'Vui lòng nhập Số nhà, tên đường.';
    }
    if ($ward === '') {
        $errors[] = 'Vui lòng nhập Phường/Xã.';
    }
    if ($district === '') {
        $errors[] = 'Vui lòng nhập Quận/Huyện.';
    }
    if ($cityProvince === '') {
        $errors[] = 'Vui lòng nhập Tỉnh/Thành phố.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Mật khẩu xác nhận không khớp.';
    }

    if (empty($errors) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $existing = db_fetch_one_prepared('SELECT id FROM users WHERE email = ? LIMIT 1', 's', [$email]);
        if ($existing && !empty($existing['id'])) {
            $errors[] = 'Email đã tồn tại';
        }
    }

    if (empty($errors)) {
        $address = $streetAddress . ', ' . $ward . ', ' . $district . ', ' . $cityProvince;
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = db_prepare('INSERT INTO users (full_name, email, password_hash, phone, street_address, ward, district, city_province, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssssss', $fullname, $email, $password_hash, $phone, $streetAddress, $ward, $district, $cityProvince, $address);
        if ($stmt->execute()) {
            $_SESSION['user'] = [
                'id' => $stmt->insert_id,
                'full_name' => $fullname,
                'name' => $fullname,
                'email' => $email,
                'phone' => $phone,
                'street_address' => $streetAddress,
                'ward' => $ward,
                'district' => $district,
                'city_province' => $cityProvince,
                'address' => $address,
            ];
            redirect($redirect);
        }
        $errors[] = 'Không thể tạo tài khoản. Vui lòng thử lại sau.';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Đăng ký tài khoản</title>
    <link rel="stylesheet" href="../bootstrap-4.6.2-dist/css/bootstrap.css" />
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css" />
    <style>
      body { margin:0; min-height:100vh; display:grid; place-items:center; font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif; background:#f4f6f8; }
      .box { width:min(540px,95vw); background:#fff; border-radius:20px; box-shadow:0 18px 50px rgba(15,23,42,.08); padding:32px; }
      h1 { margin:0 0 12px; font-size:28px; }
      .subtitle { color:#556170; margin-bottom:24px; }
      .form-control { border-radius:12px; }
      .btn-primary { border-radius:12px; padding:12px 18px; }
      .alert { border-radius:12px; }
      .field-note { color:#6b7280; font-size:13px; }
      .footer-link { color:#0d6efd; text-decoration:none; }
    </style>
</head>
<body>
    <section class="box">
        <a href="../index.php" class="d-inline-flex align-items-center mb-3 text-decoration-none text-dark"><i class="fa-solid fa-chevron-left me-2"></i>Trở về</a>
        <h1>Đăng ký khách hàng</h1>
        <p class="subtitle">Tạo tài khoản để đặt hàng, quản lý đơn và lưu địa chỉ giao hàng.</p>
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
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullname" class="form-control" value="<?php echo old('fullname'); ?>" required pattern="[A-Za-zÀ-ỹ\s]{2,50}" />
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo old('email'); ?>" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="<?php echo old('phone'); ?>" required placeholder="0901234567" pattern="(03|05|07|08|09)[0-9]{8}" />
            </div>
            <div class="mb-3">
                <label class="form-label">Số nhà, tên đường</label>
                <input type="text" name="street_address" class="form-control" value="<?php echo old('street_address'); ?>" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Phường/Xã</label>
                <input type="text" name="ward" class="form-control" value="<?php echo old('ward'); ?>" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Quận/Huyện</label>
                <input type="text" name="district" class="form-control" value="<?php echo old('district'); ?>" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Tỉnh/Thành phố</label>
                <input type="text" name="city_province" class="form-control" value="<?php echo old('city_province'); ?>" required />
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nhập lại mật khẩu</label>
                    <input type="password" name="confirm_password" class="form-control" required />
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Đăng ký</button>
        </form>
        <p class="field-note mt-3">Đã có tài khoản? <a href="login.php" class="footer-link">Đăng nhập tại đây</a>.</p>
    </section>
</body>
</html>
