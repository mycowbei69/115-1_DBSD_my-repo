<?php
class BookView
{
    var $id;
    var $title;
    var $price;
    var $page;
    function __construct()
    {
        echo "建構子: 建立物件時自動執行<br/>";
    }
    function __destruct()
    {
        echo "解構子: 物件被銷毀時自動執行<br/>";
    }
    function about_me()//press alt + <-
    {
        echo "<HR>";
        echo "SID: C113181144<br/>";
        echo "Name: 郭晉銘<br/>";
        echo "W16 EX02";
        echo "<HR>";
    }

    function header()
    {
        $this->page = "<html><head><title>";
        $this->page .= "宣告類別與建立物件</title>";
        $this->page .= "</head><body>";
    }
    function content()
    { // 圖書資料
        $this->page .= "書號: " . $this->id . "<br/>";
        $this->page .= "書名: " . $this->title . "<br/>";
        $this->page .= "書價: " . $this->price . "<br/>";
    }
    function footer()
    {   // HTML網頁結尾
        $this->page .= "</body></html>";
    }
    function getPage()
    {
        return $this->page;

    }
}
$page = new BookView();
$page->about_me(); //ctrl + left key of your mouse

$page->id = "P797";
$page->title = "ASP.NET網頁設計範例教本";
$page->price = 650;
$page->header();
$page->content();
$page->footer();
echo $page->getPage();
?>