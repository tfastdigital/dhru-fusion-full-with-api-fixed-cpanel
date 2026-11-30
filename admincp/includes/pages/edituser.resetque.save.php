<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($id) {
    dquery("update tblUsers set question_id='',question_answer=''\r\n    where id='" . $id . "'");
    if (!function_exists(sendMail)) {
        include ROOTDIR . "/includes/mail.fun.php";
    }
    sendMail("78", $id, "", $mailmerge, true);
    echo "success:" . $LNG["datasavesuccessfully"];
}

?>