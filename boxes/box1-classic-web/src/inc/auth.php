<?php
const LAB_USER = 'admin';
// const LAB_PASS = 'SuperComplexedPassword1234!!!!';   // 使い回しなので削除
const LAB_PASS = 'felicidad';

function lab_login_ok(string $u, string $p): bool {
    return $u === LAB_USER && $p === LAB_PASS;
}

function require_auth(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['auth'])) {
        header('Location: /backoffice/');
        exit;
    }
}
