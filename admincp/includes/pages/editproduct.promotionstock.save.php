<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($availablestock && $id) {
    $data["promotion_stock"] = $availablestock;
    if ($sid = $db->update("tbl_products", $data, "id='" . $id . "'")) {
        echo "success:" . $LNG["datasavesuccessfully"];
    }
} else {
    echo "error:" . $LNG["field"] . " " . $LNG["required"];
}

?>