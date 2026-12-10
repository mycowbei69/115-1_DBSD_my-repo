<?php
require "about_me.php";
echo "W13_EX01<br/>";
echo "<HR>";

if (isset($_POST["Query"])) {
    $sql = stripslashes($_POST["sql"]);
    echo "SQL指令:<b> $sql</b><br/>";
    $link = new mysqli("localhost", "root", "", "myschool_c113181144");
    mysqli_select_db($link, "myschool_c113181144");
    $result = @mysqli_query($link, $sql);
    if (mysqli_errno($link) != 0) {
        echo "錯誤代碼: " . mysqli_errno($link) . "<br/>";
        echo "錯誤訊息: " . mysqli_error($link) . "<br/>";
    } else {
        echo "<br/><table border=1>";
        echo "<tr>";
        while ($meta = mysqli_fetch_field($result))
            echo "<td>" . $meta->name . "</td>";
        echo "</tr>";

        $total_fields = mysqli_num_fields($result);
        while ($rows = mysqli_fetch_array($result, MYSQLI_NUM)) {
            echo "<tr>";
            for ($i = 0; $i < $total_fields; $i++)
                echo "<td>" . $rows[$i] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        $total_records = mysqli_num_rows($result);
        echo "記錄總數: $total_records 筆<br/><br/>";

    }
} else {
    $sql = "SELECT * FROM students";
}

?>
<form method="post" action="ch12-1.php">
    <textarea name="sql" cols="50" >
         <?php echo $sql ?>
      </textarea>
    <input type="submit" name="Query" value="查詢">
</form>