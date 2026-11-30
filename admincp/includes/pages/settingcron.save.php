<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($seperatecron == 1) {
    $_POST["seperatecron"] = 1;
} else {
    $_POST["seperatecron"] = "";
}
$_POST["cronsendbatchorder"] = preg_replace("/[^0-9]/i", "", $_POST["cronsendbatchorder"]);
$_POST["crongetbatchorder"] = preg_replace("/[^0-9]/i", "", $_POST["crongetbatchorder"]);
$_POST["cron_password"] = preg_replace("/[^0-9a-zA-Z]/i", "", $_POST["cron_password"]);
foreach ($_POST as $key => $v) {
    saveSettings($key, $v);
}
echo "reload:" . $LNG["datasavesuccessfully"];

?>