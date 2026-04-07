<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
unset($_SESSION['user']);

require_once __DIR__ . '/../includes/common.php';
cart_clear();

$redirect = isset($_GET['redirect']) ? trim($_GET['redirect']) : 'login.php';
$redirect = str_replace(["\r", "\n"], '', $redirect);
if ($redirect === '' || preg_match('/^https?:\/\//i', $redirect)) {
    $redirect = 'login.php';
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Đăng xuất...</title>
  <script>
    // Clear all localStorage cart keys (tất cả email)
    // Pattern: sv_cart_user_<email>
    (function() {
      try {
        for (let i = 0; i < localStorage.length; i++) {
          const key = localStorage.key(i);
          if (key && key.startsWith('sv_cart_user_')) {
            localStorage.removeItem(key);
            console.log('[Logout] Cleared', key);
          }
        }
      } catch (e) {
        console.warn('[Logout] Failed to clear localStorage:', e);
      }

      // Reset server cart count
      window.SERVER_CART_COUNT = 0;
      
      // Redirect immediately after clearing
      const redirectUrl = '<?php echo addslashes($redirect); ?>';
      if (redirectUrl) {
        window.location.href = redirectUrl;
      }
    })();
  </script>
</head>
<body>
  <p>Đang đăng xuất...</p>
</body>
</html>
