<?php
if ($save_token != sha1(session_id() . $_SESSION["sc_adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: " . $LNG["notindemode"] . " .";
    exit;
}
echo "debug:";
include ROOTDIR . "/includes/customfield.fun.inc.php";
saveCustomFields($id, $customfield);
echo "success:" . $LNG["datasavesuccessfully"];

?>