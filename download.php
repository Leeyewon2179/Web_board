<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$file_id = $_GET['file_id'];

$sql = "SELECT * FROM attachments WHERE file_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $file_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$file = mysqli_fetch_assoc($result);

if (!$file) {
    die("파일 정보가 없습니다.");
}

$file_path = __DIR__ . "/" . $file['stored_path'];
$original_name = $file['original_name'];

if (!file_exists($file_path)) {
    die("서버에 파일이 존재하지 않습니다.");
}

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($original_name) . "\"");
header("Content-Length: " . filesize($file_path));

readfile($file_path);
exit;
?>
