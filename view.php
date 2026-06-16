<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$post_id = $_GET['post_id'];

$sql = "SELECT post.post_id, post.title, post.content, post.created_at, post.updated_at, users.username
        FROM post
        JOIN users ON post.user_id = users.id
        WHERE post.post_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $post_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    echo "게시글이 없습니다.";
    exit;
}
// 첨부파일 조회
$file_sql = "SELECT * FROM attachments WHERE post_id = ?";
$file_stmt = mysqli_prepare($conn, $file_sql);
mysqli_stmt_bind_param($file_stmt, "i", $post_id);
mysqli_stmt_execute($file_stmt);
$files = mysqli_stmt_get_result($file_stmt);

// 댓글 조회
$comment_sql = "SELECT comment.comment_id, comment.content, comment.created_at, users.username
                FROM comment
                JOIN users ON comment.user_id = users.id
                WHERE comment.post_id = ?
                ORDER BY comment.comment_id ASC";

$comment_stmt = mysqli_prepare($conn, $comment_sql);
mysqli_stmt_bind_param($comment_stmt, "i", $post_id);
mysqli_stmt_execute($comment_stmt);
$comments = mysqli_stmt_get_result($comment_stmt);
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>게시글 보기</title>
</head>
<body>
    <h1><?= htmlspecialchars($post['title']) ?></h1>

    <p>작성자: <?= htmlspecialchars($post['username']) ?></p>
    <p>작성일: <?= $post['created_at'] ?></p>
    <p>수정일: <?= $post['updated_at'] ?></p>

    <hr>

    <div>
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>
<hr>

<h3>첨부파일</h3>

<?php if (mysqli_num_rows($files) > 0) { ?>
    <ul>
        <?php while ($file = mysqli_fetch_assoc($files)) { ?>
            <li>
                <a href="download.php?file_id=<?= $file['file_id'] ?>">
                    <?= htmlspecialchars($file['original_name']) ?>
                </a>
                (<?= $file['file_size'] ?> bytes)
            </li>
        <?php } ?>
    </ul>
<?php } else { ?>
    <p>첨부파일이 없습니다.</p>
<?php } ?>
    <hr>

    <a href="index.php">목록</a>
    <a href="edit.php?post_id=<?= $post['post_id'] ?>">수정</a>
    <a href="delete.php?post_id=<?= $post['post_id'] ?>" onclick="return confirm('정말 삭제할까요?');">삭제</a>

    <hr>

    <h2>댓글</h2>

    <?php while ($comment = mysqli_fetch_assoc($comments)) { ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <p>
                <strong><?= htmlspecialchars($comment['username']) ?></strong>
                / <?= $comment['created_at'] ?>
            </p>

            <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>

            <a href="comment_edit.php?comment_id=<?= $comment['comment_id'] ?>&post_id=<?= $post_id ?>">수정</a>
            <a href="comment_delete.php?comment_id=<?= $comment['comment_id'] ?>&post_id=<?= $post_id ?>" onclick="return confirm('댓글을 삭제할까요?');">삭제</a>
        </div>
    <?php } ?>

    <h3>댓글 작성</h3>

    <form action="comment_ok.php" method="post">
        <input type="hidden" name="post_id" value="<?= $post_id ?>">

        <textarea name="content" rows="4" cols="60" required></textarea><br>

        <button type="submit">댓글 작성</button>
    </form>
</body>
</html>
