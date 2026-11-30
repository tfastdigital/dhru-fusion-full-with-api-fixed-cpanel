<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
include ROOTDIR . "/includes/customfield.fun.inc.php";
include ROOTDIR . "/includes/fileservices.fun.php";
if ($reply) {
    replySuccessFile($md5id, $reply, $_SESSION["adminid"]);
    echo "success:" . $LNG["datasavesuccessfully"];
} else {
    $data["note"] = $note;
    $data["comments"] = $comments;
    if ($db->update("tbl_order_file", $data, "order_id=" . $id)) {
        saveCustomFields($id, $customfield);
        echo "success:" . $LNG["datasavesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
}

?>