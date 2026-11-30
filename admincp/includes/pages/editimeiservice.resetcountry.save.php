<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
$data["assigned_country"] = "";
$data["assigned_provider"] = "";
if ($db->update("tbl_services_imei", $data, "id=" . $id)) {
    echo "success:" . $LNG["countryproviders"] . " " . $LNG["reset"] . " " . $LNG["successfully"];
} else {
    echo "error:" . $LNG["datanotsave"];
}

?>