<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($slack_test) {
    SlackSendMsg($slack_test, "Test message from Dhru Fusion", "good", $_cols, true);
    echo "success:" . $LNG["datasavesuccessfully"];
}

?>