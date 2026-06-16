<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
require_once "auth.php";
require_login();

$board_id = isset($_POST['board_id']) ? intval($_POST['board_id']) : 1;
$title = trim($_POST['title']);
$content = trim($_POST['content']);
$user_id = current_user_id();

if ($title == "" || $content == "") {
    echo "<script>
            alert('제목과 내용을 입력하세요.');
            history.back();
          </script>";
    exit;
}

// 게시글 저장
$sql = "INSERT INTO post (board_id, title, content, user_id)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL 준비 실패: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "issi", $board_id, $title, $content, $user_id);

$result = mysqli_stmt_execute($stmt);

if (!$result) {
    die("게시글 작성 실패: " . mysqli_error($conn));
}

$post_id = mysqli_insert_id($conn);

// 파일 업로드 처리
if (isset($_FILES['upload_file']) && $_FILES['upload_file']['error'] != UPLOAD_ERR_NO_FILE) {

    if ($_FILES['upload_file']['error'] == UPLOAD_ERR_OK) {

        $original_name = $_FILES['upload_file']['name'];
        $tmp_name = $_FILES['upload_file']['tmp_name'];
        $file_size = $_FILES['upload_file']['size'];

        $ext = pathinfo($original_name, PATHINFO_EXTENSION);
        $stored_name = uniqid("file_", true);

        if ($ext != "") {
            $stored_name .= "." . $ext;
        }

        $stored_path = "upload/" . $stored_name;
        $save_path = __DIR__ . "/" . $stored_path;

        if (move_uploaded_file($tmp_name, $save_path)) {
            $file_sql = "INSERT INTO attachments (post_id, original_name, stored_path, file_size)
                         VALUES (?, ?, ?, ?)";

            $file_stmt = mysqli_prepare($conn, $file_sql);

            if (!$file_stmt) {
                die("파일 SQL 준비 실패: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param($file_stmt, "issi", $post_id, $original_name, $stored_path, $file_size);
            mysqli_stmt_execute($file_stmt);
            mysqli_stmt_close($file_stmt);
        } else {
            die("파일 업로드 실패");
        }

    } else {
        die("파일 업로드 중 오류가 발생했습니다.");
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

echo "<script>
        alert('게시글이 작성되었습니다. board_id={$board_id}');
        location.href = 'view.php?post_id={$post_id}';
      </script>";
?>
