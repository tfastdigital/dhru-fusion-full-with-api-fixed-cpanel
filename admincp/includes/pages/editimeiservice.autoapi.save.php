<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
dquery("update tbl_services_imei set autoapi='" . $autoapi . "' where id='" . $id . "'");
echo "success: Auto Price updated successfully";

?>