<?php
require __DIR__ . '/../inc/auth.php';
require_auth();

$dir = __DIR__ . '/uploads';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // ⚠️ 意図的に脆弱: 拡張子も内容も検証せず、元のファイル名のまま保存する。
    //    uploads/ 配下は PHP が実行される & 一覧が露出する（apache-lab.conf）。
    $name = basename($_FILES['file']['name']);
    $dest = $dir . '/' . $name;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        header('Location: /admin/?msg=' . urlencode("uploaded: $name"));
        exit;
    }
    header('Location: /admin/?msg=' . urlencode('upload failed'));
    exit;
}
header('Location: /admin/');
