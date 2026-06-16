<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$username = trim($_POST['username']);
$password = $_POST['password'];

if ($username == "" || $password == "") {
    echo "<script>
            alert('아이디와 비밀번호를 입력하세요.');
            history.back();
          </script>";
    exit;
}

// 비밀번호 암호화
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password)
        VALUES (?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL 준비 실패: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ss", $username, $hashed_password);

$result = mysqli_stmt_execute($stmt);

if ($result) {
    echo "<script>
            alert('회원가입이 완료되었습니다.');
            location.href = 'login.php';
          </script>";
} else {
    echo "<script>
            alert('회원가입 실패: 이미 존재하는 아이디일 수 있습니다.');
            history.back();
          </script>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
