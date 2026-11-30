<?php
error_reporting(0);
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
define("DEFINE_MY_ACCESS", true);
define("ADMIN", true);
define("DEFINE_DHRU_FILE", true);
require_once "../../../comm.php";
foreach ($_POST["main_tbl"] as $k => $v) {
    if ($v) {
        dquery("update tbl_navigation set `order`='" . $k . "' where id='" . $v . "'");
    }
}
echo " Menu position changed successfully";

?>