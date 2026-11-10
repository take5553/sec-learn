<?php
// ⚠️ 教材用：意図的に弱い資格情報。実運用では絶対に使わない。
//    gitleaks は .gitleaks.toml のパス allowlist でこのファイルを除外している。
const LAB_USER = 'admin';
const LAB_PASS = 'summer2024';   // hydra 用辞書 attacker/wordlists/passwords.txt に含める

function lab_login_ok(string $u, string $p): bool {
    return $u === LAB_USER && $p === LAB_PASS;
}

function require_auth(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['auth'])) {
        header('Location: /admin-login/');
        exit;
    }
}
