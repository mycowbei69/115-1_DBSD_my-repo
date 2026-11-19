<?php
require "about_me.php";
echo"W11 Ex02<br/>";
echo "<HR>";

//取得PHP程式本身
$file = basename($_SERVER["PHP_SELF"], ".php");
$fp = fopen($file. ".php", "r")//開啟檔案
    or exit("file $file.php open error<br/>");

echo "file: $file open successful<br/>";
echo "file size: " . filesize($file . ".php") . "<br/>";
fclose($fp);//close file
echo "file: $file.php has been closed<br/> ";

