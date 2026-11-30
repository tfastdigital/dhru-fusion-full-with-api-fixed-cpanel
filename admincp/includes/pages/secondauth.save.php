<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
require_once "../includes/3rdparty/googleauth.php";
if (Google2FA::verify_key($_SESSION["secretk"], $otp)) {
    dquery("update tbl_admin set google='1',\n    seclogin='" . $_SESSION["secretk"] . "' where id='" . $admn . "'");
    echo "success:" . $LNG["datasavesuccessfully"];
} else {
    echo "error: Wrong OTP";
}

?>