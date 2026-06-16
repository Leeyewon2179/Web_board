<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function current_username() {
    return $_SESSION['username'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        echo "<script>
                alert('로그인이 필요합니다.');
                location.href = 'login.php';
              </script>";
        exit;
    }
}
?>
