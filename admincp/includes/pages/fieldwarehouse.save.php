<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($name && $address && $state && $country && $zip) {
    $data["name"] = $name;
    $data["address"] = $address;
    $data["state"] = $state;
    $data["country"] = $country;
    $data["zip"] = $zip;
    if ($db->insert("tbl_warehouse", $data)) {
        echo "reload:" . $LNG["datasavesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
} else {
    echo "error:" . $LNG["datanotsave"];
}

?>