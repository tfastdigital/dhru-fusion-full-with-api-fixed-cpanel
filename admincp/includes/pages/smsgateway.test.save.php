<?php
checkDemoMode();
if (!isset($_SESSION["adminid"])) {
    exit;
}
require_once ROOTDIR . "/includes/mail.fun.php";
echo sendSMS($mobile, $templateid, $text);

?>