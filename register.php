sudo nano /var/www/html/board/register.php

<?php
require_once "auth.php";
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원가입</title>
</head>
<body>
    <h1>회원가입</h1>

    <form action="register_ok.php" method="post">
        <p>
            <label>아이디</label><br>
            <input type="text" name="username" required>
        </p>

        <p>
            <label>비밀번호</label><br>
            <input type="password" name="password" required>
        </p>

        <button type="submit">회원가입</button>
        <a href="login.php">로그인</a>
        <a href="index.php">게시판으로</a>
    </form>
</body>
</html>
