<?php
require __DIR__ . '/../inc/auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if (lab_login_ok($u, $p)) {
        $_SESSION['auth'] = true;
        $_SESSION['user'] = $u;
        header('Location: /admin/');
        exit;
    }
    $error = 'Invalid credentials';   // ← hydra の失敗判定文字列（F=Invalid credentials）
}
?>
<!doctype html>
<html lang="ja">
  <head><meta charset="utf-8"><title>Admin Login</title></head>
  <body>
    <h1>Admin Login</h1>
    <?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post" action="/admin_login/">
      <p><label>Username <input name="username"></label></p>
      <p><label>Password <input type="password" name="password"></label></p>
      <button type="submit">Login</button>
    </form>
  </body>
</html>
