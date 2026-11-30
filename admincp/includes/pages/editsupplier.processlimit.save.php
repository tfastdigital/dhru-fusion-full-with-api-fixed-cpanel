<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($imeilimit || $filelimit || $serverlimit) {
    $data["imei_limit_left"] = $imeilimit;
    $data["file_limit_left"] = $filelimit;
    $data["server_limit_left"] = $serverlimit;
    if ($db->update("tbl_supplier", $data, "id='" . $id . "'")) {
        echo "success:" . $LNG["datasavesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
} else {
    echo "error:" . $LNG["field"] . " " . $LNG["required"];
}

?>