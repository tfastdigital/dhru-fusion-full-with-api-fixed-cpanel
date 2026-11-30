<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($id) {
    dquery("update tbl_services_imei set prev_price=credit-1\r\n        where prev_price=0 and id='" . $id . "'");
    echo "success:" . $LNG["datasavesuccessfully"];
}

?>