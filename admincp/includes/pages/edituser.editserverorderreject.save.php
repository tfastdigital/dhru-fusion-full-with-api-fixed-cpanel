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
    if (rejectServer($md5id, $replycode, $_SESSION["adminid"])) {
    }
    echo "success:" . $LNG["order"] . " " . $LNG["reply"] . " " . $LNG["successfully"];
} else {
    echo "error:" . $LNG["reject"] . " " . $LNG["reason"] . " " . $LNG["required"];
}

?>