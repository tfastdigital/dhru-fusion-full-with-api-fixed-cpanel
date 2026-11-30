<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($link) {
    $data["link"] = $link;
    $data["status"] = $status;
    $db->insert("tbl_seo_links", $data);
    $data = NULL;
    echo "success:" . $LNG["datasavesuccessfully"];
}

?>