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
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>管理者ログイン — Acme Corp</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="center">
  <form class="panel" method="post" action="/admin_login/">
    <h1>管理コンソール</h1>
    <p class="sub">ACME<span style="color:var(--brand);font-weight:700">Corp</span> 社内管理システム</p>
    <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <div class="field"><label>ユーザー名</label><input name="username" autofocus></div>
    <div class="field"><label>パスワード</label><input type="password" name="password"></div>
    <button class="btn w-full" type="submit">ログイン</button>
  </form>
</div>
</body>
</html>
