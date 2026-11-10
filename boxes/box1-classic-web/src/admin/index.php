<?php
require __DIR__ . '/../inc/auth.php';
require_auth();
$msg = $_GET['msg'] ?? '';
?>
<!doctype html>
<html lang="ja">
  <head><meta charset="utf-8"><title>Admin</title></head>
  <body>
    <h1>Admin Dashboard</h1>
    <p>Logged in as <?= htmlspecialchars($_SESSION['user'] ?? '') ?></p>
    <?php if ($msg): ?><p style="color:green"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <h2>ファイルアップロード</h2>
    <form method="post" action="/admin/upload.php" enctype="multipart/form-data">
      <input type="file" name="file">
      <button type="submit">Upload</button>
    </form>
    <p>アップロード済み: <a href="/admin/uploads/">/admin/uploads/</a></p>
  </body>
</html>
