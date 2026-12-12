<?php
// box1: 社内向け管理画面。ログインと管理ダッシュボードを 1 本の URL(/backoffice/) に統合。
//   - 未認証: ログインフォーム（hydra の POST 先もここ）
//   - 認証済: 資料アップロードのダッシュボード
// トップページからの導線は出さない → gobuster で /backoffice を見つけさせる。
require __DIR__ . '/../inc/auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['auth'])) {
    // ---- 未認証: ログイン処理＋フォーム ----
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $u = $_POST['username'] ?? '';
        $p = $_POST['password'] ?? '';
        if (lab_login_ok($u, $p)) {
            $_SESSION['auth'] = true;
            $_SESSION['user'] = $u;
            header('Location: /backoffice/');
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
  <form class="panel" method="post" action="/backoffice/">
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
    <?php
    exit;
}

// ---- 認証済: 管理ダッシュボード ----
$msg = $_GET['msg'] ?? '';
?>
<!doctype html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>管理コンソール — Acme Corp</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar"><div class="container">
  <div class="brand">ACME<span>Corp</span> 管理コンソール</div>
  <div><?= htmlspecialchars($_SESSION['user'] ?? '') ?> さん</div>
</div></header>
<div class="container" style="padding:36px 20px">
  <?php if ($msg): ?><div class="notice"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <div class="panel panel-wide">
    <h1>資料アップロード</h1>
    <p class="sub">社内資料（PDF・画像など）をアップロードします。</p>
    <form method="post" action="/backoffice/upload.php" enctype="multipart/form-data">
      <div class="field"><label>ファイルを選択</label><input type="file" name="file"></div>
      <button class="btn" type="submit">アップロード</button>
    </form>
  </div>
</div>
</body>
</html>
