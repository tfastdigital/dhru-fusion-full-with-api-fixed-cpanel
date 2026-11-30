<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($titleadv && $banneradv) {
    $data["img"] = $banneradv;
    $data["img_title"] = $titleadv;
    $data["info"] = $infoadv;
    $data["readmore_link"] = $readmoreadv;
    if ($db->insert("tbl_advertisement_banners", $data)) {
        echo "success:" . $LNG["datasavesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
} else {
    echo "error:" . $LNG["field"] . " " . $LNG["required"];
}

?>