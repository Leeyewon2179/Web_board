<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$post_id = $_POST['post_id'];
$content = $_POST['content'];

// 로그인 기능 없으니까 임시로 id=1 유저 사용
$user_id = 1;

if ($content == "") {
    echo "<script>
            alert('댓글 내용을 입력하세요.');
            history.back();
          </script>";
    exit;
}

$sql = "INSERT INTO comment (post_id, content, user_id)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL 준비 실패: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "isi", $post_id, $content, $user_id);
$result = mysqli_stmt_execute($stmt);

if ($result) {
    echo "<script>
            alert('댓글이 작성되었습니다.');
            location.href = 'view.php?post_id=$post_id';
          </script>";
} else {
    echo "댓글 작성 실패: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
