<?php
if ($save_token != sha1(session_id() . $_SESSION["sc_adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($selected) {
    $data = NULL;
    $data["member"] = $selected;
    $db->update("tbl_taskgroup", $data, "id='" . $id . "'");
    echo "success: Data save successfully";
} else {
    echo "error: Field should not blank";
}

?>