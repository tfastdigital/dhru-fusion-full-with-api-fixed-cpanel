<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
include ROOTDIR . "/includes/serverservices.fun.php";
if ($replacecode) {
    $time = time();
    $date = date("Y-m-d");
    if (dquery("update tbl_order_server set reply = '" . $replacecode . "',reply_time = '" . $time . "',reply_date = '" . $date . "',reply_by_admin=" . $_SESSION["adminid"] . " where md5(order_id)='" . $md5id . "'")) {
        echo "success:" . $LNG["order"] . " " . $LNG["reply"] . " " . $LNG["successfully"];
    } else {
        echo "error:" . $LNG["not"] . " " . $LNG["save"];
    }
} else {
    echo "error:" . $LNG["reply"] . " " . $LNG["code"] . " " . $LNG["required"];
}

?>