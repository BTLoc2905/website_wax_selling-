<?php
require_once __DIR__ . '/../includes/common.php';
$user = current_user();
require_login();
$errors = [];
$success = '';

$current = db_fetch_one_prepared('SELECT id, full_name, email, phone, street_address, ward, district, city_province, address, created_at FROM users WHERE email = ? LIMIT 1', 's', [$user['email']]);

if (!$current) {
    flash_message('Không tìm thấy tài khoản. Vui lòng đăng nhập lại.');
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $streetAddress = trim($_POST['street_address'] ?? '');
    $ward = trim($_POST['ward'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $cityProvince = trim($_POST['city_province'] ?? '');

    if (!preg_match('/^[A-Za-zÀ-ỹ\s]{2,50}$/u', $fullName)) {
        $errors[] = 'Họ tên chỉ gồm chữ và khoảng trắng, từ 2 đến 50 ký tự.';
    }

    if (!preg_match('/^(03|05|07|08|09)[0-9]{8}$/', $phone)) {
        $errors[] = 'Số điện thoại không hợp lệ (ví dụ: 0901234567).';
    }

    if ($streetAddress === '' || $ward === '' || $district === '' || $cityProvince === '') {
        $errors[] = 'Vui lòng nhập đầy đủ địa chỉ: số nhà/tên đường, phường/xã, quận/huyện, tỉnh/thành phố.';
    }

    if (empty($errors)) {
        $address = $streetAddress . ', ' . $ward . ', ' . $district . ', ' . $cityProvince;
        $stmt = db_prepare('UPDATE users SET full_name = ?, phone = ?, street_address = ?, ward = ?, district = ?, city_province = ?, address = ? WHERE id = ?');
        $stmt->bind_param('sssssssi', $fullName, $phone, $streetAddress, $ward, $district, $cityProvince, $address, $current['id']);
        $stmt->execute();

        $_SESSION['user'] = [
            'id' => $current['id'],
            'full_name' => $fullName,
            'name' => $fullName,
            'email' => $current['email'],
            'phone' => $phone,
            'street_address' => $streetAddress,
            'ward' => $ward,
            'district' => $district,
            'city_province' => $cityProvince,
            'address' => $address,
        ];

        $current['full_name'] = $fullName;
        $current['phone'] = $phone;
        $current['street_address'] = $streetAddress;
        $current['ward'] = $ward;
        $current['district'] = $district;
        $current['city_province'] = $cityProvince;
        $current['address'] = $address;
        $success = 'Đã cập nhật thông tin tài khoản.';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hồ sơ khách hàng</title>
    <link rel="stylesheet" href="../bootstrap-4.6.2-dist/css/bootstrap.css" />
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css" />
    <style>
      body { margin:0; min-height:100vh; background:#f4f6f8; font-family:system-ui,Segoe UI,Roboto,Arial,sans-serif; }
      .page { max-width:920px; margin:24px auto; padding:0 16px; }
      .card { border-radius:18px; overflow:hidden; border:1px solid #e5e7eb; }
      .card-header { background:#111; color:#fff; padding:24px; }
      .card-body { padding:24px; background:#fff; }
      .item { margin-bottom:18px; }
      .item label { display:block; font-weight:700; margin-bottom:6px; color:#374151; }
      .item .value { color:#1f2937; font-size:15px; }
      .btn-logout { border-radius:12px; }
      .form-control { border-radius:10px; }
    </style>
</head>
<body>
    <div class="page">
        <a href="../index.php" class="d-inline-flex align-items-center mb-4 text-decoration-none text-dark"><i class="fa-solid fa-chevron-left me-2"></i>Về trang chủ</a>
        <div class="card">
            <div class="card-header">
                <h1 class="h4 mb-1">Thông tin tài khoản</h1>
                <p class="mb-0">Bạn đang đăng nhập bằng email <?php echo h($current['email']); ?></p>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo h($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if ($success !== ''): ?>
                    <div class="alert alert-success"><?php echo h($success); ?></div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <div class="item">
                        <label>Họ tên</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo h($current['full_name']); ?>" required pattern="[A-Za-zÀ-ỹ\s]{2,50}" />
                    </div>
                    <div class="item">
                        <label>Email</label>
                        <input type="email" class="form-control" value="<?php echo h($current['email']); ?>" readonly />
                    </div>
                    <div class="item">
                        <label>Điện thoại</label>
                        <input type="tel" name="phone" class="form-control" value="<?php echo h($current['phone']); ?>" required pattern="(03|05|07|08|09)[0-9]{8}" placeholder="0901234567" />
                    </div>
                    <div class="item">
                        <label>Số nhà, tên đường</label>
                        <input type="text" name="street_address" class="form-control" value="<?php echo h($current['street_address'] ?? ''); ?>" required />
                    </div>
                    <div class="item">
                        <label>Phường/Xã</label>
                        <input type="text" name="ward" class="form-control" value="<?php echo h($current['ward'] ?? ''); ?>" required />
                    </div>
                    <div class="item">
                        <label>Quận/Huyện</label>
                        <input type="text" name="district" class="form-control" value="<?php echo h($current['district'] ?? ''); ?>" required />
                    </div>
                    <div class="item">
                        <label>Tỉnh/Thành phố</label>
                        <input type="text" name="city_province" class="form-control" value="<?php echo h($current['city_province'] ?? ''); ?>" required />
                    </div>
                    <button type="submit" class="btn btn-success">Lưu thay đổi</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
