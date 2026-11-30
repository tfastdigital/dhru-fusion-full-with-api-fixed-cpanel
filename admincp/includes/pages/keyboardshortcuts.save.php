<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($_POST["keyboard_shortcuts"]) {
    $_POST["keyboard_shortcuts"] = 1;
} else {
    $_POST["keyboard_shortcuts"] = 0;
}
foreach ($_POST as $key => $v) {
    saveSettings($key, $v);
}
echo "success:" . $LNG["datasavesuccessfully"];

?>