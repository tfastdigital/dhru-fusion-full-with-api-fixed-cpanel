<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($_POST["user_msg"] == 0) {
    $_POST["user_msg"] = 0;
} else {
    $_POST["user_msg"] = 1;
}
$_POST["tinymc"] = "";
$_POST["usermessage"] = html_entity_decode($_POST["usermessage"]);
foreach ($_POST as $key => $v) {
    saveSettings($key, $v);
}
echo "success:" . $LNG["datasavesuccessfully"];

?>