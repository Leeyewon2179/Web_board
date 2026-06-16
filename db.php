<?php
$host = "localhost";
$user = "boarduser";
$pass = "1234";
$dbname = "board";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("DB 연결 실패: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>

