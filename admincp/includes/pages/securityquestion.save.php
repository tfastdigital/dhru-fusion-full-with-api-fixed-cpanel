<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($question) {
    $data["question"] = $question;
    $data["status"] = 1;
    $db->insert("tbl_security_question", $data);
    echo "reload:" . $LNG["datasavesuccessfully"];
}

?>