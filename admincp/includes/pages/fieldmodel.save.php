<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($Name && $apiid && $B_ID) {
    $named = explode("\n", $Name);
    foreach ($named as $N) {
        if (trim($N) && !mysqli_num_rows(dquery("select ID from tbl_mobile\nwhere Name='" . $N . "' and B_ID='" . $B_ID . "'"))) {
            $data["Name"] = $N;
            $data["api"] = $api;
            $data["apiid"] = $apiid;
            $data["B_ID"] = $B_ID;
            $db->insert("tbl_mobile", $data);
        }
    }
    echo "reload:" . $LNG["datasavesuccessfully"];
} else {
    echo "error:" . $LNG["datanotsave"];
}

?>