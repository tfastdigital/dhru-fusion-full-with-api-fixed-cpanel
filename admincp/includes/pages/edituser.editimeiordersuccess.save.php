<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
include ROOTDIR . "/includes/imeiservices.fun.php";
if ($replyscode) {
    $replycode = html_entity_decode(urldecode(base64_decode($replyscode)));
    $satus = replySuccessIMEI($md5id, $replycode, 99999, "", "", "", "", $id);
    if ($satus[0]) {
        echo "success:" . $LNG["order"] . " " . $LNG["reply"] . " " . $LNG["successfully"];
    } else {
        echo "error:" . $LNG["low"] . " " . $LNG["creditbalance"] . $satus[1];
    }
} else {
    echo "error:" . $LNG["reply"] . " " . $LNG["code"] . " " . $LNG["required"];
}

?>