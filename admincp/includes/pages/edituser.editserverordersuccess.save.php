<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
include ROOTDIR . "/includes/serverservices.fun.php";
if ($replycode) {
    $status = replySuccessServer($md5id, $replycode, $_SESSION["adminid"]);
    if ($status[0]) {
        echo "success:" . $LNG["order"] . " " . $LNG["reply"] . " " . $LNG["successfully"];
    } else {
        echo "error: " . $LNG["low"] . " " . $LNG["creditbalance"];
    }
} else {
    echo "error:" . $LNG["reply"] . " " . $LNG["code"] . " " . $LNG["required"];
}

?>