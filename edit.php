<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$post_id = $_GET['post_id'];

$sql = "SELECT * FROM post WHERE post_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $post_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    echo "게시글이 없습니다.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>게시글 수정</title>
</head>
<body>
    <h1>게시글 수정</h1>

    <form action="edit_ok.php" method="post">
        <input type="hidden" name="post_id" value="<?= $post['post_id'] ?>">

        <p>
            <label>제목</label><br>
            <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
        </p>

        <p>
            <label>내용</label><br>
            <textarea name="content" rows="10" cols="60" required><?= htmlspecialchars($post['content']) ?></textarea>
        </p>

        <button type="submit">수정하기</button>
        <a href="view.php?post_id=<?= $post['post_id'] ?>">취소</a>
    </form>
</body>
</html>
