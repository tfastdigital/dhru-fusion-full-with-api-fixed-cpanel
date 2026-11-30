<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
$_POST["addfundpoints"] = json_encode($_POST["clientgroup"]);
unset($_POST["clientgroup"]);
if ($_POST["rewardpoint"]) {
    $_POST["rewardpoint"] = 1;
} else {
    $_POST["rewardpoint"] = 0;
}
foreach ($_POST as $key => $v) {
    saveSettings($key, $v);
}
echo "success:" . $LNG["datasavesuccessfully"];

?>