<?php
session_start();  // 啟用交談期
// 檢查Session變數是否存在, 表示是否已成功登入
if ( $_SESSION["Login_session"] != true ) 
   header("Location: login.php");
echo "歡迎使用者 C113181144 郭晉銘 進入網站!<br/>";
?>