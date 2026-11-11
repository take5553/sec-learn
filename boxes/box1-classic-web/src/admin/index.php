<?php
require __DIR__ . '/../inc/auth.php';
require_auth();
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
    <form method="post" action="/admin/upload.php" enctype="multipart/form-data">
      <div class="field"><label>ファイルを選択</label><input type="file" name="file"></div>
      <button class="btn" type="submit">アップロード</button>
    </form>
  </div>
</div>
</body>
</html>
