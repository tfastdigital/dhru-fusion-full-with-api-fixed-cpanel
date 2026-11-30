<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($value) {
    $data["value"] = $value;
    $data["gateway"] = "custom";
    $data["deliverytime"] = $deliverytime;
    $db->insert("tbl_shipping_services", $data);
    echo "reload:" . $LNG["datasavesuccessfully"];
} else {
    echo "error:" . $LNG["datanotsave"];
}

?>