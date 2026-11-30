<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($name) {
    $data["name"] = $name;
    $data["address"] = $address;
    $data["state"] = $state;
    $data["country"] = $country;
    $data["zip"] = $zip;
    if ($db->update("tbl_warehouse", $data, "id='" . $id . "'")) {
        echo "success:" . $LNG["datasavesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
}

?>