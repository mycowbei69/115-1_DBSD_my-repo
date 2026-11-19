<?php
$file="guestbook.txt";

if(!file_exists($file) or filesize($file)==0){
    echo "there are no messages yet!";
}else{
    readfile($file);
}
?>

<br/>