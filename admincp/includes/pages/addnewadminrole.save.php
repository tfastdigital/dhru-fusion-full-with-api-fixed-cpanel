<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($name) {
    $data["group_name"] = $name;
    if ($access_permission) {
        $data["access"] = implode(",", $access_permission);
    }
    $data["system"] = $systememails;
    $data["account"] = $accountemails;
    $data["support"] = $supportemails;
    if ($db->insert("tbl_admin_access_group", $data)) {
        echo "success:" . $LNG["datasavesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
} else {
    echo "error:" . $LNG["adminrole"] . " " . $LNG["required"];
}

?>