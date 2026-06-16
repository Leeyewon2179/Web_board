<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$comment_id = $_GET['comment_id'];
$post_id = $_GET['post_id'];

$sql = "SELECT * FROM comment WHERE comment_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $comment_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$comment = mysqli_fetch_assoc($result);

if (!$comment) {
    echo "댓글이 없습니다.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>댓글 수정</title>
</head>
<body>
    <h1>댓글 수정</h1>

    <form action="comment_edit_ok.php" method="post">
        <input type="hidden" name="comment_id" value="<?= $comment_id ?>">
        <input type="hidden" name="post_id" value="<?= $post_id ?>">

        <textarea name="content" rows="5" cols="60" required><?= htmlspecialchars($comment['content']) ?></textarea><br>

        <button type="submit">수정하기</button>
        <a href="view.php?post_id=<?= $post_id ?>">취소</a>
    </form>
</body>
</html>
