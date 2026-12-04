<?php
session_start();

define('USERS_FILE', __DIR__ . '/data/users.json');

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function clean($v) { return trim(strip_tags($v ?? '')); }

function load_users() {
    if (!file_exists(USERS_FILE)) return [];
    return json_decode(file_get_contents(USERS_FILE), true) ?: [];
}
function save_users($users) {
    file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX);
}
function find_user($email) {
    foreach (load_users() as $u) {
        if (strcasecmp($u['email'], $email) === 0) return $u;
    }
    return null;
}
function flash($msg = null) {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}
function logo_html() {
    if (file_exists(__DIR__ . '/assets/img/logo.png')) {
        return '<img src="assets/img/logo.png" alt="CaseFlow logo" class="logo-img">';
    }
    return '<div class="logo-text">CaseFlow</div>';
}