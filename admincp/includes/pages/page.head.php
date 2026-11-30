<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
echo "<ul id=\"tabmenu\">\n    <li><a ";
if ($page == "viewpage") {
    echo "class=\"tabmenu_active\"";
}
echo " onclick=\"getContect('#tab1','main2.php?page=viewpage','','','#tabcontent',true,'#main_loader');\" id=\"tab1\" >";
echo $LNG["custompages"];
echo "</a></li>\n</ul>";
$fileverioncheck = "6.1.0";

?>