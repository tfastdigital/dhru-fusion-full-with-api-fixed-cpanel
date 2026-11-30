<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($_POST["language_chnage"]) {
    $_POST["language_chnage"] = 1;
} else {
    $_POST["language_chnage"] = 0;
}
if ($dailyemailbackup == 1) {
    $_POST["dailyemailbackup"] = 1;
} else {
    $_POST["dailyemailbackup"] = "";
}
foreach ($_POST as $key => $v) {
    saveSettings($key, $v);
}
echo "success:" . $LNG["datasavesuccessfully"];

?>