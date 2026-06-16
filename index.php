<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
require_once "auth.php";

$board_id = isset($_GET['board_id']) ? intval($_GET['board_id']) : 1;
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : "new";

if ($sort == "old") {
    $order = "ASC";
} else {
    $order = "DESC";
}

// 현재 게시판 정보 가져오기
$board_sql = "SELECT * FROM boards WHERE board_id = ?";
$board_stmt = mysqli_prepare($conn, $board_sql);
mysqli_stmt_bind_param($board_stmt, "i", $board_id);
mysqli_stmt_execute($board_stmt);
$board_result = mysqli_stmt_get_result($board_stmt);
$board = mysqli_fetch_assoc($board_result);

if (!$board) {
    echo "존재하지 않는 게시판입니다.";
    exit;
}

// 게시글 조회
if ($keyword != "") {
    $search_word = "%" . $keyword . "%";

    $sql = "SELECT post.post_id, post.board_id, post.title, post.created_at, users.username
            FROM post
            JOIN users ON post.user_id = users.id
            WHERE post.board_id = ?
              AND (post.title LIKE ? OR post.content LIKE ?)
            ORDER BY post.post_id $order";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iss", $board_id, $search_word, $search_word);
} else {
    $sql = "SELECT post.post_id, post.board_id, post.title, post.created_at, users.username
            FROM post
            JOIN users ON post.user_id = users.id
            WHERE post.board_id = ?
            ORDER BY post.post_id $order";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $board_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($board['name']) ?></title>
</head>
<body>
    <h1>게시판</h1>

    <p>
        <a href="index.php?board_id=1">자유게시판</a>
        |
        <a href="index.php?board_id=2">자료게시판</a>
        |
        <a href="user_search.php">유저 검색</a>
        |
        <?php if (is_logged_in()) { ?>
            <?= htmlspecialchars(current_username()) ?>님
            <a href="logout.php">로그아웃</a>
        <?php } else { ?>
            <a href="login.php">로그인</a>
            <a href="register.php">회원가입</a>
        <?php } ?>
    </p>

    <hr>

    <h2><?= htmlspecialchars($board['name']) ?></h2>
    <p><?= htmlspecialchars($board['description']) ?></p>

    <form action="index.php" method="get">
        <input type="hidden" name="board_id" value="<?= $board_id ?>">

        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="제목 또는 내용 검색">

        <select name="sort">
            <option value="new" <?= $sort == "new" ? "selected" : "" ?>>최신순</option>
            <option value="old" <?= $sort == "old" ? "selected" : "" ?>>오래된순</option>
        </select>

        <button type="submit">검색</button>
        <a href="index.php?board_id=<?= $board_id ?>">초기화</a>
    </form>

    <p>
        <?php if (is_logged_in()) { ?>
            <a href="write.php?board_id=<?= $board_id ?>">글쓰기</a>
        <?php } else { ?>
            <a href="login.php">로그인 후 글쓰기</a>
        <?php } ?>
    </p>

    <table border="1" cellpadding="8">
        <tr>
            <th>번호</th>
            <th>게시판ID</th>
            <th>제목</th>
            <th>작성자</th>
            <th>작성일</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['post_id'] ?></td>
                <td><?= $row['board_id'] ?></td>
                <td>
                    <a href="view.php?post_id=<?= $row['post_id'] ?>">
                        <?= htmlspecialchars($row['title']) ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
