<?php
require __DIR__ . '/../inc/auth.php';
require_auth();

$dir = __DIR__ . '/uploads';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // ⚠️ 意図的に脆弱: 拡張子も内容も検証せず、元のファイル名のまま保存する。
    //    保存先ディレクトリ(/backoffice/uploads/)はレスポンスで明かさない → gobuster で探させる。
    $name = basename($_FILES['file']['name']);
    $dest = $dir . '/' . $name;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        header('Location: /backoffice/?msg=' . urlencode('「' . $name . '」をアップロードしました。'));
        exit;
    }
    header('Location: /backoffice/?msg=' . urlencode('アップロードに失敗しました。'));
    exit;
}
header('Location: /backoffice/');
