<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$comment_id = $_POST['comment_id'];
$post_id = $_POST['post_id'];
$content = $_POST['content'];

if ($content == "") {
    echo "<script>
            alert('댓글 내용을 입력하세요.');
            history.back();
          </script>";
    exit;
}

$sql = "UPDATE comment
        SET content = ?
        WHERE comment_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL 준비 실패: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "si", $content, $comment_id);
$result = mysqli_stmt_execute($stmt);

if ($result) {
    echo "<script>
            alert('댓글이 수정되었습니다.');
            location.href = 'view.php?post_id=$post_id';
          </script>";
} else {
    echo "댓글 수정 실패: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
