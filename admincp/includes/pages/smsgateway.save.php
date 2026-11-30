<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
$sql = mysqli_fetch_assoc(dquery("select * from tbl_settings where attribute='smsgateway'"));
$smsgatewayconfig = unserialize($sql["value"]);
include_once "../includes/fun.inc.php";
foreach ($_POST as $key => $v) {
    saveSettings($key, $v, "smsgateway");
}
echo "success:" . $LNG["datasavesuccessfully"];

?>