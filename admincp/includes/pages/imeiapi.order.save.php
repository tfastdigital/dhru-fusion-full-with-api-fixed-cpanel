<?php
error_reporting(0);
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("ADMIN", true);
require_once "../../../comm.php";
foreach ($_POST["apitable"] as $k => $v) {
    if ($v) {
        dquery("update tbl_services_imei_api set sort='" . $k . "' where id='" . $v . "'");
    }
}
echo " Secondary APi connection order changed successfully";

?>