<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$post_id = $_GET['post_id'];

// 첨부파일 실제 파일 삭제를 위해 먼저 조회
$file_sql = "SELECT stored_path FROM attachments WHERE post_id = ?";
$file_stmt = mysqli_prepare($conn, $file_sql);
mysqli_stmt_bind_param($file_stmt, "i", $post_id);
mysqli_stmt_execute($file_stmt);
$file_result = mysqli_stmt_get_result($file_stmt);

while ($file = mysqli_fetch_assoc($file_result)) {
    if (file_exists($file['stored_path'])) {
        unlink($file['stored_path']);
    }
}

// 댓글 삭제
$sql1 = "DELETE FROM comment WHERE post_id = ?";
$stmt1 = mysqli_prepare($conn, $sql1);
mysqli_stmt_bind_param($stmt1, "i", $post_id);
mysqli_stmt_execute($stmt1);

// 첨부파일 DB 기록 삭제
$sql2 = "DELETE FROM attachments WHERE post_id = ?";
$stmt2 = mysqli_prepare($conn, $sql2);
mysqli_stmt_bind_param($stmt2, "i", $post_id);
mysqli_stmt_execute($stmt2);

// 게시글 삭제
$sql3 = "DELETE FROM post WHERE post_id = ?";
$stmt3 = mysqli_prepare($conn, $sql3);
mysqli_stmt_bind_param($stmt3, "i", $post_id);
$result = mysqli_stmt_execute($stmt3);

if ($result) {
    echo "<script>
            alert('게시글이 삭제되었습니다.');
            location.href = 'index.php';
          </script>";
} else {
    echo "게시글 삭제 실패: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
