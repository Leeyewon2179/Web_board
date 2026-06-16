<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$comment_id = $_GET['comment_id'];
$post_id = $_GET['post_id'];

$sql = "DELETE FROM comment WHERE comment_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL 준비 실패: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $comment_id);
$result = mysqli_stmt_execute($stmt);

if ($result) {
    echo "<script>
            alert('댓글이 삭제되었습니다.');
            location.href = 'view.php?post_id=$post_id';
          </script>";
} else {
    echo "댓글 삭제 실패: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
