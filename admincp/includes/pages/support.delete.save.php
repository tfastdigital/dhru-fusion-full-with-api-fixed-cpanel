<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($id) {
    dquery("DELETE FROM tbl_support_tickets WHERE id='" . $id . "'");
    echo "success:" . $LNG["datasavesuccessfully"] . ":" . $id;
} else {
    echo "error: " . $LNG["datanotsave"];
}
echo " ";

?>