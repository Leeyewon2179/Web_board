<?php
require_once "auth.php";

session_unset();
session_destroy();

echo "<script>
        alert('로그아웃 되었습니다.');
        location.href = 'index.php';
      </script>";
?>
