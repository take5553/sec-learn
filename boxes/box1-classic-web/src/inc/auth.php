<?php
// ⚠️ 教材用：意図的に弱い資格情報。実運用では絶対に使わない。
//    パスワードは SecLists の rockyou-75 に実在する語を使う（hydra で当たる）。
//    gitleaks は .gitleaks.toml で除外している。
const LAB_USER = 'admin';
// const LAB_PASS = 'SuperComplexedPassword1234!!!!';   // 使い回しなので削除
const LAB_PASS = 'felicidad';   // SecLists rockyou-75 の 2000 番目付近

function lab_login_ok(string $u, string $p): bool {
    return $u === LAB_USER && $p === LAB_PASS;
}

function require_auth(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['auth'])) {
        header('Location: /admin_login/');
        exit;
    }
}
