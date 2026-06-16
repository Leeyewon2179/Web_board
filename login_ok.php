<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
require_once "auth.php";

$username = trim($_POST['username']);
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL 준비 실패: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    echo "<script>
            alert('로그인 성공');
            location.href = 'index.php';
          </script>";
} else {
    echo "<script>
            alert('아이디 또는 비밀번호가 틀렸습니다.');
            history.back();
          </script>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
