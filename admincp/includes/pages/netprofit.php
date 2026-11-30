<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
include "profit.head.php";
if (!$OnlyEcommerce && !$IsFileOnly) {
    echo "<div id=\"tabcontent\"> ";
    if ($laoddefaultpage) {
        include $laoddefaultpage;
    } else {
        include "imeiprofit.php";
    }
    echo "</div>\n";
} else {
    if ($IsFileOnly) {
        echo "<div id=\"tabcontent\"> ";
        if ($laoddefaultpage) {
            include $laoddefaultpage;
        } else {
            include "fileprofit.php";
        }
        echo "</div> \n ";
    } else {
        echo "<div id=\"tabcontent\"> ";
        if ($laoddefaultpage) {
            include $laoddefaultpage;
        } else {
            include "productprofit.php";
        }
        echo "</div>\n";
    }
}
$fileverioncheck = "6.1.0";

?>