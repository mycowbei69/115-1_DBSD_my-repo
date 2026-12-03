<?php
require "about_me.php";
echo "W13_EX02<br/>";
echo "<HR>";

$link = mysqli_connect("localhost", "root", "", "myschool_c113181144")
    or die("failed to connect to MySQL database!<br/>");

echo "Connected database successfully!<br/> ";

$sql = "SELECT * FROM students";//SQL query string
echo "SQL query string $sql <br/>";
//
if ($result = mysqli_query($link, $sql)) {
    echo "<b>student data from myschool_c113181144</b><br/>";

    while($row = mysqli_fetch_assoc($result)) {
        echo $row["sno"] . "-" . $row["name"] . "<br/>";
    }
    mysqli_free_result($result);
}
mysqli_close($link);