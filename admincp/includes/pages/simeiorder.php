<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
licince\chklite("IMEI");
include "imeiorder.head.php";
echo " \r\n<div id=\"tabcontent\"> ";
if ($laoddefaultpage) {
    include $laoddefaultpage;
    $laoddefaultpage = NULL;
} else {
    include "imeiorder.new.php";
}
echo "  </div>\r\n\r\n";
$fileverioncheck = "6.1.0";

?>