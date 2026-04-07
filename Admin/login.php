<<<<<<< HEAD:Admin/login.php
<?php
require_once __DIR__ . '/../includes/common.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['adm_user'] ?? '');
    $password = $_POST['adm_pass'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Tên đăng nhập và mật khẩu không được để trống.';
    } else {
        $admin = db_fetch_one_prepared('SELECT * FROM admin_users WHERE username = ? LIMIT 1', 's', [$username]);
        if (!$admin) {
            $error = 'Sai tài khoản hoặc mật khẩu quản trị.';
        } elseif ($admin['status'] !== 'active') {
            $error = 'Tài khoản quản trị đang bị khóa.';
        } else {
            $hash = $admin['password_hash'];
            $checked = false;
            if (password_verify($password, $hash)) {
                $checked = true;
            } elseif (hash('sha256', $password) === $hash) {
                $checked = true;
            }
            if (!$checked) {
                $error = 'Sai tài khoản hoặc mật khẩu quản trị.';
            } else {
                $_SESSION['admin'] = [
                    'id' => $admin['id'],
                    'username' => $admin['username'],
                    'name' => $admin['name'],
                    'role' => $admin['role'],
                ];
                redirect(app_url('Admin/index.php'));
            }
        }
    }
}
?>
<!DOCTYPE html>
=======
<!doctype html>
>>>>>>> dbb071525e94e67b5fbab9cf43bafdca62f5095a:Admin/login.html
<html lang="vi">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="stylesheet" href="./Admin-label.css" />
    <title>Đăng nhập quản trị</title>
  </head>
  <body class="login-page">
    <main class="card">
      <div class="brand">
        <span>AD</span>
        <div>
          <h1>Đăng nhập quản trị</h1>
          <p class="sub">Khu vực dành riêng cho quản lý cửa hàng</p>
        </div>
      </div>

      <form method="post" autocomplete="off" spellcheck="false" novalidate>
        <label for="username">Tài khoản</label>
        <input id="username" name="adm_user" type="text" autocomplete="off" required />

        <label for="password">Mật khẩu</label>
        <input id="password" name="adm_pass" type="password" autocomplete="new-password" required />

        <div class="row">
          <button class="btn" type="submit">Đăng nhập</button>
        </div>
        <div class="err"><?php echo h($error); ?></div>
      </form>
    </main>
<<<<<<< HEAD:Admin/login.php
=======

    <script>
      // Tài khoản quản trị cố định
      const ADMIN_USER = {
        username: "quanly1",
        password: "1234abcd",
        role: "admin",
      };

      // Nếu đã đăng nhập admin thì vào thẳng dashboard
      (function () {
        try {
          const u = JSON.parse(
            sessionStorage.getItem("session.user") || "null",
          );
          if (u && u.role === "admin") location.replace("./index.html");
        } catch {}
      })();

      const form = document.getElementById("adminLoginForm");
      const errEl = document.getElementById("err");

      form.addEventListener("submit", function (e) {
        e.preventDefault();
        errEl.textContent = "";

        const username = (
          document.getElementById("username").value || ""
        ).trim();
        const password = document.getElementById("password").value || "";

        if (
          username !== ADMIN_USER.username ||
          password !== ADMIN_USER.password
        ) {
          errEl.textContent = "Sai tài khoản hoặc mật khẩu quản trị.";
          return;
        }

        // Clear session cũ (nếu có)
        try {
          sessionStorage.removeItem("session.user");
        } catch {}

        // Lưu phiên admin
        sessionStorage.setItem(
          "session.user",
          JSON.stringify({
            username: ADMIN_USER.username,
            role: ADMIN_USER.role,
            loginAt: new Date().toISOString(),
          }),
        );

        // Vào dashboard
        location.href = "./index.html";
      });
    </script>
>>>>>>> dbb071525e94e67b5fbab9cf43bafdca62f5095a:Admin/login.html
  </body>
</html>

