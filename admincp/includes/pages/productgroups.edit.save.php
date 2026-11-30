<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
foreach ($imei_check as $ids => $v) {
    if ($service[$ids]) {
        $data["group_name"] = $service[$ids];
        $db->update("tbl_product_group", $data, "id='" . $ids . "'");
    }
}
echo "success:" . $LNG["datasavesuccessfully"];
unset($grp);
unset($imei_check);

?>