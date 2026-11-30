<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($contents) {
    $data["content"] = $contents;
    if ($db->update("tbl_custom_page", $data, "type='index'")) {
        echo "success:  " . $LNG["savesuccessfully"] . " ";
    } else {
        echo "error: " . $LNG["datanotsave"] . " ";
    }
}

?>