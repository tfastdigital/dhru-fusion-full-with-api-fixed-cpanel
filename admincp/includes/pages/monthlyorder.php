<?php
$pageid = 236;
checkPagePermission($pageid);
include "monthlyorder.head.php";
echo "\n";
if (!$OnlyEcommerce && !$IsFileOnly) {
    echo "<div id=\"tabcontent\"> ";
    if ($defaultloadpage) {
        include $defaultloadpage;
    } else {
        include "imeiorder.report.php";
    }
    echo "</div>\n";
} else {
    if ($IsFileOnly) {
        echo "<div id=\"tabcontent\"> ";
        include "fileorder.report.php";
        echo "</div>\n";
    } else {
        echo "<div id=\"tabcontent\"> ";
        if ($defaultloadpage) {
            include $defaultloadpage;
        } else {
            include "productorder.report.php";
        }
        echo "</div>\n";
    }
}
echo " ";
$fileverioncheck = "6.1.0";

?>