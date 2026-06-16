<?php
include "db.php";
require_once "auth.php";
require_login();

$board_id = isset($_GET['board_id']) ? intval($_GET['board_id']) : 1;
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>글쓰기</title>
</head>
<body>
    <h1>글쓰기</h1>

    <p>
        현재 게시판 ID: <?= $board_id ?>
    </p>

    <form action="write_ok.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="board_id" value="<?= $board_id ?>">

        <p>
            <label>제목</label><br>
            <input type="text" name="title" required>
        </p>

        <p>
            <label>내용</label><br>
            <textarea name="content" rows="10" cols="60" required></textarea>
        </p>

        <p>
            <label>첨부파일</label><br>
            <input type="file" name="upload_file">
        </p>

        <button type="submit">작성하기</button>
        <a href="index.php?board_id=<?= $board_id ?>">목록으로</a>
    </form>
</body>
</html>
