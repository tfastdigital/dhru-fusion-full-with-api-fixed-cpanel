<?php
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("ADMIN", true);
require_once "../../../comm.php";
foreach ($_POST["main_tbl"] as $k => $v) {
    if ($v) {
        dquery("update `tbl_bannerslider_banners`  set sort='" . $k . "' where id='" . $v . "'");
    }
}
echo "Banner position changed successfully";

?>