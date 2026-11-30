<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($_POST["can_change_invoice_gateway"]) {
    $_POST["can_change_invoice_gateway"] = 1;
} else {
    $_POST["can_change_invoice_gateway"] = 0;
}
if (!is_numeric($_POST["invoiceincrement"])) {
    $_POST["invoiceincrement"] = 1;
}
foreach ($_POST as $key => $v) {
    saveSettings($key, $v);
}
echo "success:  " . $LNG["datasavesuccessfully"];

?>