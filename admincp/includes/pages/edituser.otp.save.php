<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($id) {
    dquery("update tblUsers set sndlogin='' where id='" . $id . "'");
    echo "success: OTP disabled successfully";
}

?>