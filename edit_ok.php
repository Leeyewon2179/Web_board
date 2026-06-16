<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$post_id = $_POST['post_id'];
$title = $_POST['title'];
$content = $_POST['content'];

if ($title == "" || $content == "") {
    echo "<script>
            alert('제목과 내용을 모두 입력하세요.');
            history.back();
          </script>";
    exit;
}

$sql = "UPDATE post
        SET title = ?, content = ?
        WHERE post_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL 준비 실패: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ssi", $title, $content, $post_id);

$result = mysqli_stmt_execute($stmt);

if ($result) {
    echo "<script>
            alert('게시글이 수정되었습니다.');
            location.href = 'view.php?post_id=$post_id';
          </script>";
} else {
    echo "게시글 수정 실패: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
