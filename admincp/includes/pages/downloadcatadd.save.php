<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($category) {
    $data["category"] = $category;
    $data["info"] = $info;
    $data["mid"] = $mid;
    if ($db->insert("tbl_downloadcat", $data)) {
        echo "reload:" . $LNG["datasavesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
} else {
    echo "error:" . $LNG["field"] . " " . $LNG["required"];
}
echo " ";

?>